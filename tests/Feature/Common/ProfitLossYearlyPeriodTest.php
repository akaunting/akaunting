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
 * A yearly report whose date filter spans more than one financial year has a column for each of them, named after
 * that year, with the amounts of that year only.
 */
class ProfitLossYearlyPeriodTest extends FeatureTestCase
{
    public function testItShouldNameEachCalendarYearOfTheDateFilter()
    {
        foreach (['begins', 'ends'] as $denote) {
            $this->setFinancialYear('01-01', $denote);

            $this->assertYearlyColumns('2026-01-01', '2028-12-31', [
                '2026' => ['2026-05-10', 100],
                '2027' => ['2027-05-10', 250],
                '2028' => ['2028-02-10', 400],
            ], $denote);
        }
    }

    public function testItShouldNameEachFinancialYearOfTheDateFilterByItsStart()
    {
        $this->setFinancialYear('01-04', 'begins');

        $this->assertYearlyColumns('2026-04-01', '2028-03-31', [
            '2026' => ['2026-05-10', 100],
            '2027' => ['2028-02-10', 250],
        ]);
    }

    public function testItShouldNameEachFinancialYearOfTheDateFilterByItsEnd()
    {
        $this->setFinancialYear('01-04', 'ends');

        $this->assertYearlyColumns('2026-04-01', '2028-03-31', [
            '2027' => ['2026-05-10', 100],
            '2028' => ['2028-02-10', 250],
        ]);
    }

    public function testItShouldLinkALaterYearToItsOwnDates()
    {
        foreach (['begins' => '2027', 'ends' => '2028'] as $denote => $column) {
            $this->setFinancialYear('01-04', $denote);

            $this->assertLaterYearLink('2026-04-01', '2028-03-31', '2028-02-10', $column, '2027-04-01', '2028-03-31');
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

        $this->assertYearlyColumns('2026-04-01', '2027-03-31', ['2026' => ['2027-01-20', 100]]);

        $this->setFinancialYear('01-04', 'ends');

        $this->assertYearlyColumns('2026-04-01', '2027-03-31', ['2027' => ['2027-01-20', 100]]);

        $this->setFinancialYear('01-01', 'begins');

        $this->assertYearlyColumns('2026-01-01', '2026-12-31', ['2026' => ['2026-05-10', 100]]);
    }

    /**
     * Load the report with one income in each year, and compare its columns and their income totals.
     *
     * @param array $years label => [paid_at, amount]
     */
    protected function assertYearlyColumns(string $start_date, string $end_date, array $years, string $message = ''): void
    {
        $this->travelTo(Date::parse('2026-12-22 12:00:00'));

        $this->loginAs();

        $transactions = [];

        foreach ($years as [$paid_at, $amount]) {
            $transactions[] = Transaction::factory()->income()->create(['paid_at' => $paid_at . ' 10:00:00', 'amount' => $amount]);
        }

        $this->setRequest(['start_date' => $start_date, 'end_date' => $end_date]);

        $report = new ProfitLoss($this->createReport());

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

    protected function createReport(): Report
    {
        return Report::create([
            'company_id' => company_id(),
            'class' => ProfitLoss::class,
            'name' => 'Profit & Loss',
            'description' => 'Profit & Loss',
            'settings' => ['group' => 'category', 'period' => 'yearly', 'basis' => 'accrual'],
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
