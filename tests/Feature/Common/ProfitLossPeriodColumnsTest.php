<?php

namespace Tests\Feature\Common;

use App\Models\Banking\Transaction;
use App\Models\Common\Report;
use App\Reports\ProfitLoss;
use App\Utilities\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Tests\Feature\FeatureTestCase;

/**
 * A report has a column for each period its date filter touches, named after that period, with the amounts of that
 * period only: a yearly one for each financial year, and the last period too when only a part of it is in the filter.
 */
class ProfitLossPeriodColumnsTest extends FeatureTestCase
{
    public function testItShouldNameEachCalendarYearOfTheDateFilter()
    {
        foreach (['begins', 'ends'] as $denote) {
            $this->setFinancialYear('01-01', $denote);

            $this->assertColumns('2026-01-01', '2028-12-31', [
                '2026' => ['2026-05-10', 100],
                '2027' => ['2027-05-10', 250],
                '2028' => ['2028-02-10', 400],
            ], $denote);
        }
    }

    public function testItShouldNameEachFinancialYearOfTheDateFilterByItsStart()
    {
        $this->setFinancialYear('01-04', 'begins');

        $this->assertColumns('2026-04-01', '2028-03-31', [
            '2026' => ['2026-05-10', 100],
            '2027' => ['2028-02-10', 250],
        ]);
    }

    public function testItShouldNameEachFinancialYearOfTheDateFilterByItsEnd()
    {
        $this->setFinancialYear('01-04', 'ends');

        $this->assertColumns('2026-04-01', '2028-03-31', [
            '2027' => ['2026-05-10', 100],
            '2028' => ['2028-02-10', 250],
        ]);
    }

    public function testItShouldHaveAColumnForEachFinancialYearOfADateFilterThatStartsInsideOne()
    {
        $years = [
            ['2026-07-10', 100],
            ['2027-07-10', 250],
            ['2028-04-15', 400],
        ];

        foreach (['begins' => ['2026', '2027', '2028'], 'ends' => ['2027', '2028', '2029']] as $denote => $labels) {
            $this->setFinancialYear('01-04', $denote);

            $this->assertColumns('2026-06-01', '2028-05-31', array_combine($labels, $years), $denote);
        }
    }

    public function testItShouldHaveAColumnForEachQuarterOfADateFilterThatStartsInsideOne()
    {
        $this->setFinancialYear('01-04', 'begins');

        $this->assertColumns('2026-05-15', '2026-11-10', [
            'Apr 2026 - Jun 2026' => ['2026-05-20', 100],
            'Jul 2026 - Sep 2026' => ['2026-08-10', 250],
            'Oct 2026 - Dec 2026' => ['2026-11-05', 400],
        ], '', 'quarterly');
    }

    public function testItShouldHaveAColumnForEachMonthOfADateFilterThatStartsInsideOne()
    {
        $this->setFinancialYear('01-01', 'begins');

        $this->assertColumns('2026-01-20', '2026-03-10', [
            'Jan 2026' => ['2026-01-25', 100],
            'Feb 2026' => ['2026-02-10', 250],
            'Mar 2026' => ['2026-03-05', 400],
        ], '', 'monthly');
    }

    public function testItShouldHaveAColumnForEachWeekOfADateFilterThatStartsInsideOne()
    {
        $this->setFinancialYear('01-01', 'begins');

        $this->assertColumns('2026-02-10', '2026-02-20', [
            '05 Feb 2026 - 11 Feb 2026' => ['2026-02-10', 100],
            '12 Feb 2026 - 18 Feb 2026' => ['2026-02-15', 250],
            '19 Feb 2026 - 25 Feb 2026' => ['2026-02-20', 400],
        ], '', 'weekly');
    }

    public function testItShouldLinkALaterYearToItsOwnDates()
    {
        foreach (['begins' => '2027', 'ends' => '2028'] as $denote => $column) {
            $this->setFinancialYear('01-04', $denote);

            $this->assertLaterYearLink('2026-04-01', '2028-03-31', '2028-02-10', $column, '2027-04-01', '2028-03-31');
        }

        // The last year of the date filter, of which only a part is in it
        foreach (['begins' => '2028', 'ends' => '2029'] as $denote => $column) {
            $this->setFinancialYear('01-04', $denote);

            $this->assertLaterYearLink('2026-06-01', '2028-05-31', '2028-04-15', $column, '2028-04-01', '2028-05-31');
        }

        $this->setFinancialYear('01-01', 'begins');

        $this->assertLaterYearLink('2026-01-01', '2027-12-31', '2027-05-10', '2027', '2027-01-01', '2027-12-31');
    }

    /**
     * What was right already and has to stay so: a date filter of one financial year.
     */
    public function testItShouldKeepTheColumnOfASingleYear()
    {
        $this->setFinancialYear('01-04', 'begins');

        $this->assertColumns('2026-04-01', '2027-03-31', ['2026' => ['2027-01-20', 100]]);

        $this->setFinancialYear('01-04', 'ends');

        $this->assertColumns('2026-04-01', '2027-03-31', ['2027' => ['2027-01-20', 100]]);

        $this->setFinancialYear('01-01', 'begins');

        $this->assertColumns('2026-01-01', '2026-12-31', ['2026' => ['2026-05-10', 100]]);
    }

    /**
     * Load the report with one income in each period, and compare its columns and their income totals.
     *
     * @param array $years label => [paid_at, amount]
     */
    protected function assertColumns(string $start_date, string $end_date, array $years, string $message = '', string $period = 'yearly'): void
    {
        $this->travelTo(Date::parse('2026-12-22 12:00:00'));

        $this->loginAs();

        $transactions = [];

        foreach ($years as [$paid_at, $amount]) {
            $transactions[] = Transaction::factory()->income()->create(['paid_at' => $paid_at . ' 10:00:00', 'amount' => $amount]);
        }

        $this->setRequest(['start_date' => $start_date, 'end_date' => $end_date]);

        $report = new ProfitLoss($this->createReport($period));

        $message = trim($message . ' ' . $start_date . ' - ' . $end_date);

        $this->assertSame(array_map('strval', array_keys($years)), $report->dates, $message);

        $totals = array_map(fn ($year) => $year[1], $years);

        $this->assertEquals(array_combine($report->dates, $totals), $report->footer_totals['income'], $message);

        foreach ($transactions as $transaction) {
            $transaction->forceDelete();
        }
    }

    /**
     * Open the report with incomes in two years, and check the link of the figure of the later one.
     */
    protected function assertLaterYearLink(string $start_date, string $end_date, string $paid_at, string $column, string $start, string $end): void
    {
        $this->travelTo(Date::parse('2026-12-22 12:00:00'));

        $this->loginAs();

        $first = Transaction::factory()->income()->create(['paid_at' => $start_date . ' 10:00:00', 'amount' => 100]);
        $later = Transaction::factory()->income()->create(['paid_at' => $paid_at . ' 10:00:00', 'amount' => 250, 'category_id' => $first->category_id]);

        $content = $this->get(route('reports.show', ['report' => $this->createReport()->id, 'start_date' => $start_date, 'end_date' => $end_date]))
            ->assertOk()
            ->assertSeeText($column)
            ->getContent();

        preg_match_all('/href="([^"]*list_records=all&search=[^"]*)"/', $content, $links);

        $message = $column . ' of ' . $start_date . ' - ' . $end_date;

        $this->assertCount(2, $links[1], $message);
        $this->assertStringEndsWith("search=category_id:{$later->category_id} paid_at>={$start} paid_at<={$end}", $links[1][1], $message);

        $this->get(str_replace(' ', '%20', $links[1][1]))
            ->assertOk()
            ->assertViewHas('transactions', fn ($transactions) => $transactions->pluck('id')->all() === [$later->id]);

        $first->forceDelete();
        $later->forceDelete();
    }

    protected function createReport(string $period = 'yearly'): Report
    {
        return Report::create([
            'company_id' => company_id(),
            'class' => ProfitLoss::class,
            'name' => 'Profit & Loss',
            'description' => 'Profit & Loss',
            'settings' => ['group' => 'category', 'period' => $period, 'basis' => 'accrual'],
            'created_from' => 'core::test',
            'created_by' => $this->user->id,
        ]);
    }

    protected function setRequest(array $query): void
    {
        app()->instance('request', Request::create('/' . company_id() . '/common/reports', 'GET', $query));

        Facade::clearResolvedInstance('request');
    }

    protected function setFinancialYear(string $start, string $denote): void
    {
        setting(['localisation.financial_start' => $start, 'localisation.financial_denote' => $denote]);
    }
}
