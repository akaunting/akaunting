<?php

namespace Tests\Feature\Common;

use App\Jobs\Document\CreateDocument;
use App\Models\Banking\Transaction;
use App\Models\Document\Document;
use App\Utilities\Date;
use App\Widgets\CashFlow;
use App\Widgets\ProfitLoss;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Tests\Feature\FeatureTestCase;

/**
 * The Cash Flow and Profit & Loss widgets share their totals out over the quarters of the financial year when asked
 * for the quarterly period. Each quarter has an income and an expense, so each bar is the amount of its own quarter.
 */
class WidgetQuarterlyPeriodTest extends FeatureTestCase
{
    public static function financialYears(): array
    {
        // [financial start, denote, the first day of each quarter, labels]
        return [
            'starts 1 January' => ['01-01', 'begins', ['2026-01-01', '2026-04-01', '2026-07-01', '2026-10-01'], ['Jan 2026', 'Apr 2026', 'Jul 2026', 'Oct 2026']],
            'starts 1 April' => ['01-04', 'begins', ['2026-04-01', '2026-07-01', '2026-10-01', '2027-01-01'], ['Apr 2026', 'Jul 2026', 'Oct 2026', 'Jan 2027']],
            'starts 1 April, denoted by its end' => ['01-04', 'ends', ['2026-04-01', '2026-07-01', '2026-10-01', '2027-01-01'], ['Apr 2026', 'Jul 2026', 'Oct 2026', 'Jan 2027']],
            'starts 1 February' => ['01-02', 'begins', ['2026-02-01', '2026-05-01', '2026-08-01', '2026-11-01'], ['Feb 2026', 'May 2026', 'Aug 2026', 'Nov 2026']],
        ];
    }

    /**
     * @dataProvider financialYears
     */
    public function testCashFlowShouldShowEachQuarterOfTheFinancialYear(string $start, string $denote, array $quarters, array $labels)
    {
        $this->setFinancialYear($start, $denote);
        $this->createTransactions($quarters);

        $chart = $this->getChart(CashFlow::class, ['period' => 'quarter']);

        $this->assertSame($labels, $chart->getLabels());
        $this->assertSame([100.0, 200.0, 300.0, 400.0], $this->getData($chart, 0));
        $this->assertSame([-10.0, -20.0, -30.0, -40.0], $this->getData($chart, 1));
        $this->assertSame([90.0, 180.0, 270.0, 360.0], $this->getData($chart, 2));
    }

    /**
     * @dataProvider financialYears
     */
    public function testProfitLossShouldShowEachQuarterOfTheFinancialYear(string $start, string $denote, array $quarters, array $labels)
    {
        $this->setFinancialYear($start, $denote);
        $this->createTransactions($quarters);

        // An invoice and a bill in the second quarter, counted with the transactions of their quarter
        $this->createDocument(Document::INVOICE_TYPE, $quarters[1], 1000);
        $this->createDocument(Document::BILL_TYPE, $quarters[1], 500);

        $chart = $this->getChart(ProfitLoss::class, ['period' => 'quarter']);

        $this->assertSame($labels, $chart->getLabels());
        $this->assertSame([100.0, 1200.0, 300.0, 400.0], $this->getData($chart, 0));
        $this->assertSame([10.0, 520.0, 30.0, 40.0], $this->getData($chart, 1));
    }

    public function testTheQuartersOfARangeOverTwoFinancialYearsShouldBeShown()
    {
        $this->setFinancialYear('01-04', 'begins');
        $this->createTransactions(['2025-10-01', '2026-01-01', '2026-04-01', '2026-07-01']);

        $query = ['period' => 'quarter', 'start_date' => '2025-10-01', 'end_date' => '2026-09-30'];

        $chart = $this->getChart(CashFlow::class, $query);

        $this->assertSame(['Oct 2025', 'Jan 2026', 'Apr 2026', 'Jul 2026'], $chart->getLabels());
        $this->assertSame([100.0, 200.0, 300.0, 400.0], $this->getData($chart, 0));

        $chart = $this->getChart(ProfitLoss::class, $query);

        $this->assertSame([100.0, 200.0, 300.0, 400.0], $this->getData($chart, 0));
    }

    public function testARangeThatDoesNotStartOnAQuarterShouldCountEverything()
    {
        $this->setFinancialYear('01-01', 'begins');
        // Paid on 15 May, 15 August and 31 October
        $this->createTransactions(['2026-04-01', '2026-07-01', '2026-09-17']);

        // The quarters the range reaches into: Apr - Jun, Jul - Sep and Oct - Dec
        $query = ['period' => 'quarter', 'start_date' => '2026-05-15', 'end_date' => '2026-11-14'];

        $this->assertSame([100.0, 200.0, 300.0], $this->getData($this->getChart(CashFlow::class, $query), 0));
        $this->assertSame([100.0, 200.0, 300.0], $this->getData($this->getChart(ProfitLoss::class, $query), 0));
    }

    public function testTheMonthlyPeriodShouldStillShowEachMonth()
    {
        $this->setFinancialYear('01-04', 'begins');
        $this->createTransactions(['2026-04-01', '2026-07-01', '2026-10-01', '2027-01-01']);

        $chart = $this->getChart(CashFlow::class, ['period' => 'month']);

        $this->assertCount(12, $chart->getLabels());
        $this->assertSame([0.0, 100.0, 0.0, 0.0, 200.0, 0.0, 0.0, 300.0, 0.0, 0.0, 400.0, 0.0], $this->getData($chart, 0));
    }

    protected function setFinancialYear(string $start, string $denote): void
    {
        $this->loginAs();
        $this->travelTo(Date::parse('2026-12-10 12:00:00'));

        setting([
            'localisation.financial_start' => $start,
            'localisation.financial_denote' => $denote,
        ]);
    }

    /**
     * In the middle of each quarter an income of 100, 200, 300, 400 and an expense of 10, 20, 30, 40.
     */
    protected function createTransactions(array $quarters): void
    {
        foreach ($quarters as $index => $quarter) {
            $paid_at = Date::parse($quarter)->addMonth()->addDays(14)->toDateTimeString();

            Transaction::factory()->income()->create(['paid_at' => $paid_at, 'amount' => 100 * ($index + 1)]);
            Transaction::factory()->expense()->create(['paid_at' => $paid_at, 'amount' => 10 * ($index + 1)]);
        }
    }

    protected function createDocument(string $type, string $quarter, float $price): void
    {
        $issued_at = Date::parse($quarter)->addMonth()->addDays(14);

        $request = array_merge(Document::factory()->$type()->raw(), [
            'status' => ($type === Document::INVOICE_TYPE) ? 'sent' : 'received',
            'issued_at' => $issued_at->toDateTimeString(),
            'due_at' => $issued_at->copy()->addMonth()->toDateTimeString(),
            'items' => [['name' => 'Item', 'quantity' => 1, 'price' => $price, 'tax_ids' => [], 'discount' => 0, 'discount_type' => 'percentage']],
        ]);

        unset($request['discount'], $request['discount_type']);

        $this->dispatch(new CreateDocument($request));
    }

    protected function getChart(string $class, array $query)
    {
        app()->instance('request', Request::create('/' . company_id() . '/common/dashboards', 'GET', $query));

        Facade::clearResolvedInstance('request');

        $widget = new $class();
        $widget->setData();

        return $widget->data['chart'];
    }

    protected function getData($chart, int $index): array
    {
        return array_map('floatval', $chart->getSeries()[$index]->data);
    }
}
