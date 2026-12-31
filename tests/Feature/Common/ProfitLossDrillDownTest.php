<?php

namespace Tests\Feature\Common;

use App\Models\Banking\Transaction;
use App\Models\Common\Report;
use App\Reports\ProfitLoss;
use App\Utilities\Date;
use Tests\Feature\FeatureTestCase;

/**
 * A figure of the Profit & Loss report links to the transactions of its column: the dates of the link are
 * those of the month, quarter or financial year the column is for, whatever day the report is opened on.
 */
class ProfitLossDrillDownTest extends FeatureTestCase
{
    public function testItShouldLinkAMonthToItsOwnDatesOnTheLastDayOfALongerMonth()
    {
        $this->assertDrillDown('2026-12-31', 'monthly', '2026-02-10', 'Feb 2026', '2026-02-01', '2026-02-28');
        $this->assertDrillDown('2026-12-31', 'monthly', '2026-04-10', 'Apr 2026', '2026-04-01', '2026-04-30');

        // 29 days in a leap year, opened on the 30th
        $this->assertDrillDown('2024-12-30', 'monthly', '2024-02-29', 'Feb 2024', '2024-02-01', '2024-02-29');
    }

    public function testItShouldLinkAQuarterToItsOwnDatesOnTheLastDayOfALongerMonth()
    {
        $this->assertDrillDown('2026-12-31', 'quarterly', '2026-04-10', 'Apr 2026 - Jun 2026', '2026-04-01', '2026-06-30');

        // The first and the last quarter of a year from December, of which the first ends in February
        $this->setFinancialYear('01-12', 'begins');

        $this->assertDrillDown('2026-12-31', 'quarterly', '2026-12-10', 'Dec 2026 - Feb 2027', '2026-12-01', '2027-02-28');
        $this->assertDrillDown('2026-12-31', 'quarterly', '2027-11-10', 'Sep 2027 - Nov 2027', '2027-09-01', '2027-11-30');
    }

    public function testItShouldLinkAYearToTheFinancialYearNamedByItsStart()
    {
        $this->setFinancialYear('01-04', 'begins');

        // Both sides of 1 January, which are in the same year from April
        $this->assertDrillDown('2026-12-22', 'yearly', '2026-05-10', '2026', '2026-04-01', '2027-03-31');
        $this->assertDrillDown('2027-02-10', 'yearly', '2027-01-20', '2026', '2026-04-01', '2027-03-31');

        // The year before, chosen on the date filter
        $this->assertDrillDown('2026-12-22', 'yearly', '2025-05-10', '2025', '2025-04-01', '2026-03-31', ['start_date' => '2025-04-01', 'end_date' => '2026-03-31']);
    }

    public function testItShouldLinkAYearToTheFinancialYearNamedByItsEnd()
    {
        $this->setFinancialYear('01-04', 'ends');

        $this->assertDrillDown('2026-12-22', 'yearly', '2026-05-10', '2027', '2026-04-01', '2027-03-31');
        $this->assertDrillDown('2027-02-10', 'yearly', '2027-01-20', '2027', '2026-04-01', '2027-03-31');

        $this->assertDrillDown('2026-12-22', 'yearly', '2025-05-10', '2026', '2025-04-01', '2026-03-31', ['start_date' => '2025-04-01', 'end_date' => '2026-03-31']);
    }

    public function testItShouldLinkAYearThatHasNotStartedYet()
    {
        $dates = ['start_date' => '2027-04-01', 'end_date' => '2028-03-31'];

        $this->setFinancialYear('01-04', 'begins');

        $this->assertDrillDown('2026-12-22', 'yearly', '2027-05-10', '2027', '2027-04-01', '2028-03-31', $dates);

        $this->setFinancialYear('01-04', 'ends');

        $this->assertDrillDown('2026-12-22', 'yearly', '2027-05-10', '2028', '2027-04-01', '2028-03-31', $dates);
    }

    public function testItShouldLinkAYearThatStartsOnAnotherDayOfTheMonth()
    {
        $this->setFinancialYear('06-04', 'begins');

        $this->assertDrillDown('2026-12-22', 'yearly', '2026-05-10', '2026', '2026-04-06', '2027-04-05');
    }

    /**
     * What was right already and has to stay so.
     */
    public function testItShouldKeepTheLinksOfCalendarYearsAndWeeks()
    {
        foreach (['begins', 'ends'] as $denote) {
            $this->setFinancialYear('01-01', $denote);

            $this->assertDrillDown('2026-12-31', 'yearly', '2026-05-10', '2026', '2026-01-01', '2026-12-31');

            // A year that has not started yet
            $this->assertDrillDown('2026-12-31', 'yearly', '2027-05-10', '2027', '2027-01-01', '2027-12-31', ['start_date' => '2027-01-01', 'end_date' => '2027-12-31']);
        }

        $this->assertDrillDown('2026-12-31', 'weekly', '2026-02-10', '05 Feb 2026 - 11 Feb 2026', '2026-02-05', '2026-02-11');
        $this->assertDrillDown('2026-12-22', 'monthly', '2026-02-10', 'Feb 2026', '2026-02-01', '2026-02-28');

        // Part of a month, chosen on the date filter
        $this->assertDrillDown('2026-12-22', 'monthly', '2026-02-10', 'Feb 2026', '2026-02-05', '2026-02-20', ['start_date' => '2026-02-05', 'end_date' => '2026-02-20']);
    }

    /**
     * Open the report on a day with one income, and follow the link of its figure to the list of transactions.
     */
    protected function assertDrillDown(string $today, string $period, string $paid_at, string $column, string $start, string $end, array $query = []): void
    {
        $this->travelTo(Date::parse($today . ' 12:00:00'));

        $this->loginAs();

        $transaction = Transaction::factory()->income()->create(['paid_at' => $paid_at . ' 10:00:00', 'amount' => 100]);

        $report = Report::create([
            'company_id' => company_id(),
            'class' => ProfitLoss::class,
            'name' => 'Profit & Loss',
            'description' => 'Profit & Loss',
            'settings' => ['group' => 'category', 'period' => $period, 'basis' => 'accrual'],
            'created_from' => 'core::test',
            'created_by' => $this->user->id,
        ]);

        $content = $this->get(route('reports.show', ['report' => $report->id] + $query))
            ->assertOk()
            ->assertSeeText($column)
            ->getContent();

        preg_match_all('/href="([^"]*list_records=all&search=[^"]*)"/', $content, $links);

        $message = $period . ' ' . $column . ' on ' . $today;

        $this->assertCount(1, $links[1], $message);
        $this->assertStringEndsWith("search=category_id:{$transaction->category_id} paid_at>={$start} paid_at<={$end}", $links[1][0], $message);

        $this->get(str_replace(' ', '%20', $links[1][0]))
            ->assertOk()
            ->assertViewHas('transactions', fn ($transactions) => $transactions->pluck('id')->all() === [$transaction->id]);

        $transaction->forceDelete();
    }

    protected function setFinancialYear(string $start, string $denote): void
    {
        setting(['localisation.financial_start' => $start, 'localisation.financial_denote' => $denote]);
    }
}
