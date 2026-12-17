<?php

namespace Tests\Feature\Common;

use App\Events\Document\PaidAmountCalculated;
use App\Jobs\Banking\CreateTransaction;
use App\Jobs\Banking\MatchBankingDocumentTransaction;
use App\Jobs\Document\CreateDocument;
use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Models\Setting\Currency;
use App\Traits\Documents;
use App\Utilities\Date;
use App\View\Components\Contacts\Show\Content;
use Illuminate\Support\Facades\Event;
use Tests\Feature\FeatureTestCase;

/**
 * The open and overdue amounts at the top of the customer and vendor pages.
 *
 * A draft has not been sent or received yet, so nothing is owed on it. The contact
 * lists already leave drafts out of the same amounts (Contact::getOpenAttribute,
 * Contact::getOverdueAttribute), and the page has to leave them out as well.
 */
class ContactSummaryTest extends FeatureTestCase
{
    public function testItLeavesDraftInvoicesOutOfTheCustomerSummary(): void
    {
        $customer = Contact::factory()->customer()->enabled()->create();

        $this->createDocument('invoice', $customer, 'draft', 100, '-20 days');
        $this->createDocument('invoice', $customer, 'draft', 70, '+20 days');
        $this->createDocument('invoice', $customer, 'sent', 40, '-20 days');
        $this->createDocument('invoice', $customer, 'sent', 30, '+20 days');

        $this->assertSummary($customer, 'customer', 40, 30);
    }

    public function testItLeavesDraftBillsOutOfTheVendorSummary(): void
    {
        $vendor = Contact::factory()->vendor()->enabled()->create();

        $this->createDocument('bill', $vendor, 'draft', 100, '-20 days');
        $this->createDocument('bill', $vendor, 'draft', 70, '+20 days');
        $this->createDocument('bill', $vendor, 'received', 40, '-20 days');
        $this->createDocument('bill', $vendor, 'received', 30, '+20 days');

        $this->assertSummary($vendor, 'vendor', 40, 30);
    }

    /**
     * Cancelled and paid ones are left out too. A status a module or the API stores is in the books,
     * as in the reports and widgets, so the page and the list both count it.
     */
    public function testItCountsTheSameDocumentsOnThePageAndInTheList(): void
    {
        $customer = Contact::factory()->customer()->enabled()->create();

        $this->createDocument('invoice', $customer, 'cancelled', 500, '-20 days');
        $this->createDocument('invoice', $customer, 'paid', 300, '+20 days');
        $this->createDocument('invoice', $customer, 'viewed', 40, '-20 days');
        $this->createDocument('invoice', $customer, 'partial', 30, '+20 days');
        $this->createDocument('invoice', $customer, 'issued', 7, '-20 days');

        $this->assertSummary($customer, 'customer', 47, 30);
        $this->assertEquals(77, $customer->fresh()->unpaid);
    }

    /**
     * 500 of the 1,000 EUR are left, 625 USD at the 0.80 of the invoice. The payment at 0.90 is 555.56 USD, and the
     * 69.44 USD it is apart from the 625 USD it settles are an exchange difference, not something the customer owes.
     */
    public function testItLeavesTheExchangeDifferenceOfAPaymentOutOfTheAmounts(): void
    {
        $this->createEuro();

        $customer = Contact::factory()->customer()->enabled()->create();

        $overdue = $this->createDocument('invoice', $customer, 'sent', 1000, '-20 days', 'EUR', 0.8);
        $open = $this->createDocument('invoice', $customer, 'sent', 200, '+20 days', 'EUR', 0.8);

        $this->pay($overdue, 500, 0.9);
        $this->pay($open, 40, 0.5);

        $this->assertSame('partial', $overdue->fresh()->status);
        $this->assertSame('partial', $open->fresh()->status);

        $this->assertSummary($customer, 'customer', 625, 200);
        $this->assertListSummary('invoice', 625, 200);
    }

    public function testItLeavesTheExchangeDifferenceOfABillPaymentOutOfTheAmounts(): void
    {
        $this->createEuro();

        $vendor = Contact::factory()->vendor()->enabled()->create();

        $this->pay($this->createDocument('bill', $vendor, 'received', 1000, '-20 days', 'EUR', 0.8), 500, 0.9);
        $this->pay($this->createDocument('bill', $vendor, 'received', 200, '+20 days', 'EUR', 0.8), 40, 0.5);

        $this->assertSummary($vendor, 'vendor', 625, 200);
        $this->assertListSummary('bill', 625, 200);
    }

    /**
     * Credits or retainers are not payments: apps add them through PaidAmountCalculated, also to a document with no
     * payment, which is not partial.
     */
    public function testItTakesWhatAppsSettleOffTheAmounts(): void
    {
        $customer = Contact::factory()->customer()->enabled()->create();

        $overdue = $this->createDocument('invoice', $customer, 'sent', 100, '-20 days');
        $open = $this->createDocument('invoice', $customer, 'sent', 70, '+20 days');
        $this->createDocument('invoice', $customer, 'draft', 11, '+20 days');

        $this->pay($overdue, 20, 1);

        $applied = [$overdue->id => 30, $open->id => 25];

        Event::listen(PaidAmountCalculated::class, function (PaidAmountCalculated $event) use ($applied) {
            $event->model->paid_amount += $applied[$event->model->id] ?? 0;
        });

        $this->assertSummary($customer, 'customer', 50, 45);
        $this->assertListSummary('invoice', 50, 45, 11);
    }

    public function testItCountsADocumentDueTodayAsOpen(): void
    {
        $customer = Contact::factory()->customer()->enabled()->create();

        $this->createDocument('invoice', $customer, 'sent', 40, 'today');
        $this->createDocument('invoice', $customer, 'sent', 30, 'yesterday');

        $this->assertSummary($customer, 'customer', 30, 40);
        $this->assertListSummary('invoice', 30, 40);
    }

    /**
     * The amounts at the top of the lists of documents and of contacts, of all the contacts.
     */
    protected function assertListSummary(string $type, float $overdue, float $open, float $draft = 0): void
    {
        $totals = (new class { use Documents; })->getTotalsForFutureDocuments($type);

        $this->assertEqualsWithDelta(['overdue' => $overdue, 'open' => $open, 'draft' => $draft], $totals, 0.001);
    }

    protected function assertSummary(Contact $contact, string $type, float $overdue, float $open): void
    {
        $this->loginAs();

        $component = new Content($type, $contact->fresh());
        $component->render();

        $this->assertSame(money($overdue)->format(), $component->summary_amounts['overdue_exact']);
        $this->assertSame(money($open)->format(), $component->summary_amounts['open_exact']);

        // The same amounts as in the list of contacts
        $contact = $contact->fresh();

        $this->assertEquals($overdue, $contact->overdue);
        $this->assertEquals($open, $contact->open);
    }

    protected function createDocument(string $type, Contact $contact, string $status, float $price, string $due, ?string $currency_code = null, float $currency_rate = 1): Document
    {
        $issued_at = Date::now()->subDays(30)->format('Y-m-d H:i:s');
        $due_at = Date::now()->modify($due)->format('Y-m-d H:i:s');

        $request = Document::factory()->$type()->raw([
            'contact_id' => $contact->id,
            'contact_name' => $contact->name,
            'contact_email' => $contact->email,
            'currency_code' => $currency_code ?? default_currency(),
            'currency_rate' => $currency_rate,
            'issued_at' => $issued_at,
            'due_at' => $due_at,
            'status' => $status,
        ]);

        $request['items'] = [
            [
                'type' => $type,
                'name' => 'Item',
                'description' => 'Item',
                'quantity' => '1',
                'price' => $price,
                'currency' => $currency_code ?? default_currency(),
            ],
        ];

        return $this->dispatch(new CreateDocument($request));
    }

    /**
     * A payment in the currency of the document, recorded at the rate of its own day and then connected to it.
     */
    protected function pay(Document $document, float $amount, float $currency_rate): void
    {
        $type = $document->type === Document::INVOICE_TYPE ? Transaction::INCOME_TYPE : Transaction::EXPENSE_TYPE;

        $transaction = $this->dispatch(new CreateTransaction(Transaction::factory()->$type()->raw([
            'contact_id' => $document->contact_id,
            'amount' => $amount,
            'currency_code' => $document->currency_code,
            'currency_rate' => $currency_rate,
        ])));

        $this->dispatch(new MatchBankingDocumentTransaction($document, $transaction));
    }

    protected function createEuro(): void
    {
        Currency::where('code', 'EUR')->firstOr(fn () => Currency::factory()->enabled()->create([
            'code' => 'EUR',
            'rate' => 0.9,
            'precision' => 2,
        ]));
    }
}
