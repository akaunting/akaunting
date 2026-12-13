<?php

namespace Tests\Feature\Document;

use App\Events\Document\PaidAmountCalculated;
use App\Jobs\Document\CreateDocument;
use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Notifications\Sale\Invoice as InvoiceNotification;
use App\Traits\Omnipay;
use Illuminate\Support\Facades\Event;
use Tests\Feature\FeatureTestCase;

/**
 * What apps settle a document with outside banking, such as credits applied through Credit Debit Notes or retainers
 * applied through Retainers, reaches the places that ask what is left to pay: online payment, the contact's balances
 * and the invoice email. The paid and amount_due accessors keep reading the payments only.
 */
class DocumentSettledAmountTest extends FeatureTestCase
{
    public function testItShouldAddWhatAppsSettleToTheSettledAmountOnly(): void
    {
        [$invoice, $paid, $applied] = $this->createInvoiceSettledByAnApp();

        $this->assertEquals($paid, $invoice->paid);
        $this->assertEquals($this->round($invoice, $invoice->amount - $paid), $invoice->amount_due);

        $this->assertEquals($this->round($invoice, $paid + $applied), $invoice->getSettledAmount());
        $this->assertEquals($this->round($invoice, $invoice->amount - $paid - $applied), $invoice->balance_due);
    }

    public function testItShouldGiveTheAmountDueWhenNoAppSettlesTheDocument(): void
    {
        [$invoice, $paid] = $this->createInvoiceSettledByAnApp(false);

        $this->assertEquals($paid, $invoice->getSettledAmount());
        $this->assertEquals($invoice->amount_due, $invoice->balance_due);
    }

    public function testItShouldKeepThePaidAmountACallerSetOnTheDocument(): void
    {
        [$invoice] = $this->createInvoiceSettledByAnApp();

        $invoice->paid_amount = 12.5;

        $invoice->getSettledAmount();

        $this->assertEquals(12.5, $invoice->paid_amount);

        unset($invoice->paid_amount);

        $invoice->getSettledAmount();

        $this->assertArrayNotHasKey('paid_amount', $invoice->getAttributes());
    }

    public function testItShouldTakeWhatAppsSettleOffTheContactBalance(): void
    {
        [$invoice, $paid, $applied] = $this->createInvoiceSettledByAnApp();

        $contact = Contact::find($invoice->contact_id);

        // The factory may give the contact other invoices: only this one's applied amount comes off the payments
        $due = $contact->invoices->filter->isOutstanding()->sum(fn ($item) => $item->convertToDefault($item->amount_due, $item->currency_code, $item->currency_rate));

        $expected = $due - $invoice->convertToDefault($applied, $invoice->currency_code, $invoice->currency_rate);

        $this->assertEqualsWithDelta($expected, $contact->unpaid, 0.01);
        $this->assertEqualsWithDelta($expected, $contact->open + $contact->overdue, 0.01);
    }

    public function testItShouldTakeWhatAppsSettleOffTheAmountDueInTheInvoiceEmail(): void
    {
        [$invoice, $paid, $applied] = $this->createInvoiceSettledByAnApp();

        $replacements = (new InvoiceNotification($invoice, 'invoice_new_customer'))->getTagsReplacement();

        $this->assertEquals((string) money($invoice->amount - $paid - $applied, $invoice->currency_code), (string) $replacements[2]);
    }

    public function testItShouldChargeOnlineWhatIsLeftAfterWhatAppsSettle(): void
    {
        [$invoice, $paid, $applied] = $this->createInvoiceSettledByAnApp();

        $gateway = new class {
            public $options;

            public function purchase($options)
            {
                $this->options = $options;

                throw new \Exception('Stopped before sending');
            }
        };

        $payment = new class {
            use Omnipay;

            public $logger;

            public $module;

            public function getReturnUrl($invoice)
            {
                return 'https://example.test/return';
            }

            public function getCancelUrl($invoice)
            {
                return 'https://example.test/cancel';
            }
        };

        $payment->gateway = $gateway;
        $payment->logger = new class {
            public function info($message)
            {
            }
        };
        $payment->module = new class {
            public function getName()
            {
                return 'Test';
            }
        };

        $payment->purchase($invoice, request());

        $this->assertEquals($this->round($invoice, $invoice->amount - $paid - $applied), $gateway->options['amount']);
    }

    /**
     * An invoice with a payment of a fifth of its amount and, when an app settles it, three tenths settled by the app.
     */
    protected function createInvoiceSettledByAnApp(bool $with_app = true): array
    {
        $invoice = $this->dispatch(new CreateDocument(
            Document::factory()->invoice()->items()->sent()->raw()
        ));

        $paid = $this->round($invoice, $invoice->amount / 5);
        $applied = $with_app ? $this->round($invoice, $invoice->amount * 3 / 10) : 0;

        Transaction::factory()->income()->create([
            'document_id' => $invoice->id,
            'contact_id' => $invoice->contact_id,
            'amount' => $paid,
            'currency_code' => $invoice->currency_code,
            'currency_rate' => $invoice->currency_rate,
        ]);

        $invoice = $invoice->fresh();
        $invoice->status = 'partial';
        $invoice->saveQuietly();

        if ($with_app) {
            Event::listen(PaidAmountCalculated::class, function (PaidAmountCalculated $event) use ($invoice, $applied) {
                if ($event->model->id === $invoice->id) {
                    $event->model->paid_amount += $applied;
                }
            });
        }

        return [$invoice, $paid, $applied];
    }

    protected function round(Document $document, $amount): float
    {
        return round($amount, currency($document->currency_code)->getPrecision());
    }
}
