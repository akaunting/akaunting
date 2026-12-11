<?php

namespace Tests\Feature\Common;

use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Jobs\Document\CreateDocument;
use App\Models\Common\Report;
use App\Models\Document\Document;
use App\Models\Setting\Tax;
use App\Reports\TaxSummary;
use App\Utilities\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Tests\Feature\FeatureTestCase;

/**
 * The Tax Summary report shows the tax of invoices as income and the tax of bills as expense,
 * on the date of the document on the accrual basis and, on the cash basis, the share of it
 * that was paid on the date of each payment.
 */
class TaxSummaryTest extends FeatureTestCase
{
    public function testItShouldShowTheTaxOfInvoicesAndBillsOnTheAccrualBasis()
    {
        $this->loginAs();
        $this->travelTo(Date::parse('2024-12-15 12:00:00'));

        $tax = Tax::factory()->enabled()->create(['name' => 'VAT', 'type' => 'normal', 'rate' => 10]);

        $this->createDocument(Document::INVOICE_TYPE, $tax, 200, '2024-03-10 10:00:00');
        $this->createDocument(Document::BILL_TYPE, $tax, 50, '2024-05-20 10:00:00');

        $report = $this->loadReport('accrual');

        $march = $report->getFormattedDate(Date::parse('2024-03-10'));
        $may = $report->getFormattedDate(Date::parse('2024-05-20'));

        $this->assertEqualsWithDelta(20, $report->row_values['VAT']['income'][$march], 0.01);
        $this->assertEqualsWithDelta(-5, $report->row_values['VAT']['expense'][$may], 0.01);

        $this->assertEqualsWithDelta(15, array_sum($report->footer_totals['VAT']), 0.01);
    }

    public function testItShouldShowThePaidShareOfTheTaxOnTheCashBasis()
    {
        $this->loginAs();
        $this->travelTo(Date::parse('2024-12-15 12:00:00'));

        $tax = Tax::factory()->enabled()->create(['name' => 'VAT', 'type' => 'normal', 'rate' => 10]);

        // 200 and 20 of tax, of which half is paid in April and the other half in June
        $invoice = $this->createDocument(Document::INVOICE_TYPE, $tax, 200, '2024-03-10 10:00:00');

        $this->pay($invoice, 110, '2024-04-05 10:00:00');
        $this->pay($invoice->fresh(), 110, '2024-06-05 10:00:00');

        $report = $this->loadReport('cash');

        $march = $report->getFormattedDate(Date::parse('2024-03-10'));
        $april = $report->getFormattedDate(Date::parse('2024-04-05'));
        $june = $report->getFormattedDate(Date::parse('2024-06-05'));

        $this->assertEqualsWithDelta(0, $report->row_values['VAT']['income'][$march], 0.01);
        $this->assertEqualsWithDelta(10, $report->row_values['VAT']['income'][$april], 0.01);
        $this->assertEqualsWithDelta(10, $report->row_values['VAT']['income'][$june], 0.01);
    }

    public function testItShouldListWithholdingTaxesOnlyWhenAskedFor()
    {
        $this->loginAs();
        $this->travelTo(Date::parse('2024-12-15 12:00:00'));

        Tax::factory()->enabled()->create(['name' => 'VAT', 'type' => 'normal', 'rate' => 10]);
        Tax::factory()->enabled()->create(['name' => 'WHT', 'type' => 'withholding', 'rate' => 5]);

        $this->assertSame(['VAT'], array_keys($this->loadReport('accrual')->tables));
        $this->assertSame(['WHT'], array_keys($this->loadReport('accrual', 'yes')->tables));
    }

    protected function createDocument(string $type, Tax $tax, float $price, string $issued_at): Document
    {
        $request = Document::factory()->$type()->raw();

        $request = array_merge($request, [
            'status' => ($type === Document::INVOICE_TYPE) ? 'sent' : 'received',
            'currency_code' => setting('default.currency'),
            'currency_rate' => 1,
            'issued_at' => $issued_at,
            'due_at' => Date::parse($issued_at)->addMonth()->toDateTimeString(),
            'items' => [[
                'name' => 'Line',
                'quantity' => 1,
                'price' => $price,
                'tax_ids' => [$tax->id],
                'discount' => 0,
                'discount_type' => 'percentage',
            ]],
        ]);

        unset($request['discount'], $request['discount_type']);

        return $this->dispatch(new CreateDocument($request));
    }

    protected function pay(Document $document, float $amount, string $paid_at): void
    {
        $this->dispatch(new CreateBankingDocumentTransaction($document, [
            'type' => 'income',
            'amount' => $amount,
            'paid_at' => $paid_at,
            'currency_code' => $document->currency_code,
            'currency_rate' => 1,
            'payment_method' => 'offline-payments.cash.1',
        ]));
    }

    protected function loadReport(string $basis, string $withholding = 'no'): TaxSummary
    {
        $request = Request::create('/' . company_id() . '/common/reports', 'GET', [
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
        ]);

        app()->instance('request', $request);

        Facade::clearResolvedInstance('request');

        return new TaxSummary(new Report([
            'class' => TaxSummary::class,
            'name' => 'TaxSummary',
            'settings' => ['period' => 'monthly', 'basis' => $basis, 'withholding' => $withholding],
        ]));
    }
}
