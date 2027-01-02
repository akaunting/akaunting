<?php

namespace Tests\Feature\Commands;

use App\Jobs\Banking\CreateTransaction;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DuplicateDocument;
use App\Listeners\Update\V33\Version332;
use App\Models\Banking\Transaction;
use App\Models\Document\Document;
use App\Models\Document\DocumentItemTax;
use App\Notifications\Sale\Invoice as InvoiceNotification;
use App\Utilities\Date;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\FeatureTestCase;

class RecurringCheckTest extends FeatureTestCase
{
    public $recurring_count;

    protected function setUp(): void
    {
        parent::setUp();

        $this->recurring_count = 7;
    }

    public function testItShouldCreateCorrectNumberOfRecurringInvoicesByCount(): void
    {
        Notification::fake();

        $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('documents', $this->recurring_count + 1);

        Notification::assertSentToTimes($this->user, InvoiceNotification::class, $this->recurring_count);
    }

    public function testItShouldCreateCorrectNumberOfRecurringInvoicesByDate(): void
    {
        Notification::fake();

        $this->dispatch(new CreateDocument($this->getInvoiceRequest('date')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('documents', $this->recurring_count + 1);

        Notification::assertSentToTimes($this->user, InvoiceNotification::class, $this->recurring_count);
    }

    public function testItShouldNotCreateAnyRecurringInvoiceByCount(): void
    {
        Notification::fake();

        $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        Date::setTestNow(Date::today()->subDays($this->recurring_count));

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('documents', 1);

        Notification::assertNotSentTo($this->user, InvoiceNotification::class);
    }

    public function testItShouldNotCreateAnyRecurringInvoiceByDate(): void
    {
        Notification::fake();

        $this->dispatch(new CreateDocument($this->getInvoiceRequest('date')));

        Date::setTestNow(Date::today()->subDays($this->recurring_count));

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('documents', 1);

        Notification::assertNotSentTo($this->user, InvoiceNotification::class);
    }

    public function testItShouldCreateRecurringInvoicesWithItemTaxesOfInvoiceType(): void
    {
        Notification::fake();

        $template = $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        // The command forgets the current company once it is done
        $this->company->makeCurrent();

        $invoices = Document::invoice()->where('parent_id', $template->id)->get();

        $this->assertCount($this->recurring_count, $invoices);

        foreach ($invoices as $invoice) {
            $this->assertCount(1, $invoice->item_taxes);
            $this->assertEquals(Document::INVOICE_TYPE, $invoice->item_taxes->first()->type);
        }

        // The invoice export reads the item taxes by type
        $this->assertEquals($this->recurring_count, DocumentItemTax::invoice()->whereIn('document_id', $invoices->pluck('id'))->count());

        $this->assertEquals(Document::INVOICE_RECURRING_TYPE, $template->item_taxes()->first()->type);
    }

    public function testItShouldUpdateItemTaxesOfInvoicesAlreadyCreatedFromTemplate(): void
    {
        Notification::fake();

        $template = $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        // The command forgets the current company once it is done
        $this->company->makeCurrent();

        $invoices = Document::invoice()->where('parent_id', $template->id)->pluck('id');

        // What the recurring check left before 3.3.2
        DocumentItemTax::whereIn('document_id', $invoices)->update(['type' => Document::INVOICE_RECURRING_TYPE]);

        (new Version332())->updateRecurringDocumentItemTaxes();

        $this->assertEquals($this->recurring_count, DocumentItemTax::invoice()->whereIn('document_id', $invoices)->count());

        $this->assertEquals(Document::INVOICE_RECURRING_TYPE, $template->item_taxes()->first()->type);
    }

    public function testItShouldNotCreateAgainAnInvoiceWhoseIssueDateWasChanged(): void
    {
        Notification::fake();

        $template = $this->dispatch(new CreateDocument($this->getMonthlyInvoiceRequest()));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        $this->assertEquals(3, Document::invoice()->where('parent_id', $template->id)->count());

        // The invoice of last month is moved two days later
        $moved = Document::invoice()->where('parent_id', $template->id)->orderBy('issued_at')->get()->get(1);
        $moved->issued_at = Date::parse($moved->issued_at)->addDays(2)->toDateTimeString();
        $moved->save();

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        $this->assertEquals(3, Document::invoice()->where('parent_id', $template->id)->count());

        Notification::assertSentToTimes($this->user, InvoiceNotification::class, 3);
    }

    public function testItShouldCreateAgainAnInvoiceThatIsMissingFromTheSchedule(): void
    {
        Notification::fake();

        $template = $this->dispatch(new CreateDocument($this->getMonthlyInvoiceRequest()));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        // An invoice is moved, while the one of this month failed to be created
        $invoices = Document::invoice()->where('parent_id', $template->id)->orderBy('issued_at')->get();

        $moved = $invoices->get(1);
        $moved->issued_at = Date::parse($moved->issued_at)->addDays(2)->toDateTimeString();
        $moved->save();

        $missing_date = Date::parse($invoices->last()->issued_at)->toDateString();
        $invoices->last()->forceDelete();

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        $created = Document::invoice()->where('parent_id', $template->id)->get();

        $this->assertCount(3, $created);
        $this->assertTrue($created->contains(fn ($invoice) => Date::parse($invoice->issued_at)->toDateString() == $missing_date));
    }

    public function testItShouldCreateTheInvoicesOfAScheduleThatWasChanged(): void
    {
        Notification::fake();

        $template = $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        // The schedule starts again in a week, which leaves the invoices created so far off it
        $template->recurring->update(['started_at' => Date::today()->addDays(8)->toDateTimeString()]);

        Date::setTestNow(Date::today()->addDays(10));

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        $this->assertEquals($this->recurring_count + 3, Document::invoice()->where('parent_id', $template->id)->count());
    }

    public function testItShouldCreateTheNextInvoiceWhenOneWasDuplicatedWithAnotherDate(): void
    {
        Notification::fake();

        $template = $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        $invoice = Document::invoice()->where('parent_id', $template->id)->first();

        $duplicate = $this->dispatch(new DuplicateDocument($invoice));
        $duplicate->issued_at = Date::today()->subDays(30)->toDateTimeString();
        $duplicate->save();

        $this->assertEquals($template->id, $duplicate->parent_id);

        Date::setTestNow(Date::today()->addDay());

        $this->artisan('recurring:check');

        $this->company->makeCurrent();

        $this->assertTrue(Document::invoice()->where('parent_id', $template->id)->whereDate('issued_at', Date::today())->exists());
    }

    public function testItShouldCreateCorrectNumberOfRecurringExpensesByCount(): void
    {
        $this->dispatch(new CreateTransaction($this->getExpenseRequest('count')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('transactions', $this->recurring_count + 1);
    }

    public function testItShouldCreateCorrectNumberOfRecurringExpensesByDate(): void
    {
        $this->dispatch(new CreateTransaction($this->getExpenseRequest('date')));

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('transactions', $this->recurring_count + 1);
    }

    public function testItShouldNotCreateAnyRecurringExpenseByCount(): void
    {
        $this->dispatch(new CreateTransaction($this->getExpenseRequest('count')));

        Date::setTestNow(Date::today()->subDays($this->recurring_count));

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('transactions', 1);
    }

    public function testItShouldNotCreateAnyRecurringExpenseByDate(): void
    {
        $this->dispatch(new CreateTransaction($this->getExpenseRequest('date')));

        Date::setTestNow(Date::today()->subDays($this->recurring_count));

        $this->artisan('recurring:check');

        $this->assertDatabaseCount('transactions', 1);
    }

    public function testItShouldSkipAScheduleWithAnInvalidFrequencyAndCreateTheOnesAfterIt(): void
    {
        Notification::fake();

        $invalid = $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));
        $invalid->recurring->update(['frequency' => 'invalid']);

        $template = $this->dispatch(new CreateDocument($this->getInvoiceRequest('count')));

        $this->assertGreaterThan($invalid->recurring->id, $template->recurring->id);

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check')->assertSuccessful();

        $this->company->makeCurrent();

        $this->assertEquals(0, Document::invoice()->where('parent_id', $invalid->id)->count());
        $this->assertEquals($this->recurring_count, Document::invoice()->where('parent_id', $template->id)->count());
    }

    public function getInvoiceRequest(string $limit_by): array
    {
        $request = Document::factory()->invoice()->items()->sent()->recurring()->raw();

        return array_merge($request, $this->getRecurringData($limit_by));
    }

    public function getMonthlyInvoiceRequest(): array
    {
        return array_merge($this->getInvoiceRequest('count'), [
            'recurring_frequency' => 'monthly',
            'recurring_started_at' => Date::today()->startOfMonth()->subMonths(2),
        ]);
    }

    public function getExpenseRequest(string $limit_by): array
    {
        $request = Transaction::factory()->expense()->recurring()->raw();

        return array_merge($request, $this->getRecurringData($limit_by));
    }

    public function getRecurringData(string $limit_by): array
    {
        $data = [
            'recurring_started_at' => Date::today()->subDays($this->recurring_count - 1),
            'recurring_limit' => $limit_by,
        ];

        if ($limit_by == 'count') {
            $data['recurring_limit_count'] = 20;
        }

        if ($limit_by == 'date') {
            $data['recurring_limit_date'] = Date::today()->addDays($this->recurring_count + 5)->toDateTimeString();
        }

        return $data;
    }
}
