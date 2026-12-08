<?php

namespace Tests\Feature\Common;

use App\Imports\Banking\Transfers as TransfersImport;
use App\Interfaces\Utility\DocumentNumber;
use App\Interfaces\Utility\TransactionNumber;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Jobs\Banking\CreateTransaction;
use App\Jobs\Banking\CreateTransfer;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Models\Banking\Transaction;
use App\Models\Banking\Transfer;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Utilities\Date;
use App\Utilities\Numbers;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Tests\Feature\FeatureTestCase;

/**
 * The numbers of the transactions and documents: how they are made, that a number in use is not
 * given again on any path that makes one, and the lock the paths take them under.
 */
class NextNumberTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->loginAs();
    }

    // Transactions

    public function testItShouldMakeTheTransactionNumberFromTheSettings()
    {
        $this->setSettings('transaction', ['number_prefix' => 'PAY-', 'number_digit' => 4, 'number_next' => 7]);

        $this->assertSame('PAY-0007', $this->nextTransactionNumber());
    }

    public function testItShouldMoveTheNextTransactionNumberOnWhenATransactionIsCreatedFromTheForm()
    {
        // The factory moves the setting on itself, so the next number is read after it
        $request = Transaction::factory()->income()->raw();

        $number = $this->nextTransactionNumber();
        $next = (int) setting('transaction.number_next');

        $this->post(route('transactions.store'), array_merge($request, ['number' => $number]))
            ->assertOk();

        $this->assertTrue(Transaction::where('number', $number)->exists());
        $this->assertSame($next + 1, (int) setting('transaction.number_next'));
    }

    public function testItShouldSkipTheTransactionNumbersInUseWhenTheSettingIsBehind()
    {
        $taken = $this->createTransaction();

        $this->pointSettingAt('transaction', $taken->number);

        $number = $this->nextTransactionNumber();

        $this->assertNotSame($taken->number, $number);
        $this->assertFalse(Transaction::where('number', $number)->exists());
    }

    public function testItShouldNumberTheRecurringTransactionsInTheirOwnSeries()
    {
        $request = Transaction::factory()->income()->recurring()->raw();

        $next = (int) setting('transaction.number_next');

        $template = $this->dispatch(new CreateTransaction($request));

        $this->assertTrue($template->isRecurringTransaction());
        $this->assertStringStartsWith((string) setting('transaction-recurring.number_prefix'), $template->number);
        $this->assertSame($next, (int) setting('transaction.number_next'));
    }

    public function testItShouldGiveTheNextNumberToATransactionWhoseNumberWasTakenOnTheWay()
    {
        // Both requests got the same number before either of them was saved
        $request = Transaction::factory()->income()->raw();

        $first = $this->dispatch(new CreateTransaction($request));
        $second = $this->dispatch(new CreateTransaction(Transaction::factory()->income()->raw(['number' => $request['number']])));

        $this->assertSame($request['number'], $first->number);
        $this->assertNotSame($first->number, $second->number);
        $this->assertSame(1, Transaction::where('number', $first->number)->count());
        $this->assertNotContains($this->nextTransactionNumber(), [$first->number, $second->number]);
    }

    public function testItShouldKeepAFreeTransactionNumberTheUserTyped()
    {
        $this->post(route('transactions.store'), Transaction::factory()->income()->raw(['number' => 'MY-OWN-1']))
            ->assertOk();

        $this->assertTrue(Transaction::where('number', 'MY-OWN-1')->exists());
    }

    public function testItShouldRefuseATransactionNumberInUseOnTheFormAndTheApi()
    {
        $taken = $this->createTransaction();

        $this->withExceptionHandling()
            ->postJson(route('transactions.store'), Transaction::factory()->income()->raw(['number' => $taken->number]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('number');

        $this->api()
            ->postJson(route('api.transactions.store'), Transaction::factory()->income()->raw(['number' => $taken->number]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('number');

        $this->assertSame(1, Transaction::where('number', $taken->number)->count());
    }

    public function testItShouldCreateATransactionWithTheNextNumberOverTheApi()
    {
        $number = $this->nextTransactionNumber();

        $this->api()
            ->postJson(route('api.transactions.store'), Transaction::factory()->income()->raw(['number' => $number]))
            ->assertCreated();

        $this->assertNotSame($number, $this->nextTransactionNumber());
    }

    public function testItShouldGiveTheTransactionsOfATransferTheirOwnNumbers()
    {
        $taken = $this->createTransaction();

        $this->pointSettingAt('transaction', $taken->number);

        $transfer = $this->dispatch(new CreateTransfer(Transfer::factory()->raw()));

        $this->assertUniqueNumbers([$taken->number, $transfer->expense_transaction->number, $transfer->income_transaction->number]);
    }

    public function testItShouldGiveTheTransactionsOfImportedTransfersTheirOwnNumbers()
    {
        $taken = $this->createTransaction();

        $this->pointSettingAt('transaction', $taken->number);

        Excel::import(new TransfersImport, public_path('files/import/transfers.xlsx'));

        $numbers = Transaction::pluck('number')->all();

        $this->assertGreaterThan(1, count($numbers));
        $this->assertUniqueNumbers($numbers);
    }

    public function testItShouldGiveAPaymentOfAnInvoiceTheNextNumber()
    {
        $invoice = $this->createDocument('invoice', ['status' => 'sent']);

        $taken = $this->createTransaction();

        $this->pointSettingAt('transaction', $taken->number);

        // The payments made without a number, like the ones of the payment apps, take the next one
        $payment = $this->dispatch(new CreateBankingDocumentTransaction($invoice, [
            'type' => 'income',
            'payment_method' => 'offline-payments.cash.1',
        ]));

        $this->assertUniqueNumbers([$taken->number, $payment->number]);
    }

    public function testItShouldRefuseAPaymentNumberInUseOnThePaymentForm()
    {
        $invoice = $this->createDocument('invoice', ['status' => 'sent']);

        $taken = $this->createTransaction();

        $this->withExceptionHandling()
            ->postJson(route('modals.documents.document.transactions.store', $invoice->id), [
                'paid_at' => now()->toDateString(),
                'account_id' => setting('default.account'),
                'amount' => $invoice->amount,
                'currency_code' => $invoice->currency_code,
                'currency_rate' => 1,
                'payment_method' => 'offline-payments.cash.1',
                'document_id' => $invoice->id,
                'category_id' => $invoice->category_id,
                'type' => 'income',
                'number' => $taken->number,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('number');
    }

    public function testItShouldGiveADuplicatedTransactionANewNumber()
    {
        $transaction = $this->createTransaction();

        $this->pointSettingAt('transaction', $transaction->number);

        $this->get(route('transactions.duplicate', $transaction->id))
            ->assertRedirect();

        $this->assertUniqueNumbers(Transaction::pluck('number')->all());
        $this->assertSame(2, Transaction::count());
    }

    public function testItShouldGiveTheRecurringTransactionsNewNumbers()
    {
        Notification::fake();

        $template = $this->dispatch(new CreateTransaction(array_merge(
            Transaction::factory()->expense()->recurring()->raw(),
            ['recurring_started_at' => Date::today()->subDays(2), 'recurring_limit' => 'count', 'recurring_limit_count' => 20]
        )));

        $taken = $this->createTransaction();

        $this->pointSettingAt('transaction', $taken->number);

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        // The command leaves the company it worked in
        $this->company->makeCurrent();

        $made = Transaction::where('parent_id', $template->id)->pluck('number')->all();

        $this->assertCount(3, $made);
        $this->assertUniqueNumbers(array_merge([$taken->number], $made));
    }

    public function testItShouldOnlyCountTheTransactionNumbersOfTheCompany()
    {
        $other = $this->createTransaction();
        $other->forceFill(['company_id' => $this->company->id + 1000])->saveQuietly();

        $transaction = $this->dispatch(new CreateTransaction(Transaction::factory()->income()->raw(['number' => $other->number])));

        $this->assertSame($other->number, $transaction->number);
    }

    // Documents

    public function testItShouldMakeTheDocumentNumberFromTheSettingsOfItsType()
    {
        $this->setSettings('invoice', ['number_prefix' => 'IN-', 'number_digit' => 3, 'number_next' => 12]);
        $this->setSettings('bill', ['number_prefix' => 'BI-', 'number_digit' => 4, 'number_next' => 5]);

        $this->assertSame('IN-012', $this->nextDocumentNumber('invoice'));
        $this->assertSame('BI-0005', $this->nextDocumentNumber('bill'));
    }

    public function testItShouldMoveOnlyTheNextNumberOfTheTypeOfTheDocument()
    {
        $request = Document::factory()->invoice()->items()->raw();

        $invoice_next = (int) setting('invoice.number_next');
        $bill_next = (int) setting('bill.number_next');

        $this->dispatch(new CreateDocument(array_merge($request, ['document_number' => $this->nextDocumentNumber('invoice')])));

        $this->assertSame($invoice_next + 1, (int) setting('invoice.number_next'));
        $this->assertSame($bill_next, (int) setting('bill.number_next'));
    }

    public function testItShouldSuggestTheNextFreeNumberOnTheFormOfANewDocument()
    {
        $this->setSettings('invoice', ['number_prefix' => 'IN-', 'number_digit' => 3, 'number_next' => 12]);

        foreach (['IN-012', 'IN-013'] as $number) {
            $this->dispatch(new CreateDocument(Document::factory()->invoice()->items()->raw(['document_number' => $number])));
        }

        // As when the next number is set back in the settings
        $this->setSettings('invoice', ['number_next' => 12]);

        $this->get(route('invoices.create'))
            ->assertOk()
            ->assertSee('IN-014')
            ->assertDontSee('IN-012')
            ->assertDontSee('IN-013');

        $this->assertSame(14, (int) setting('invoice.number_next'));
    }

    public function testItShouldLetAnInvoiceAndABillHaveTheSameNumber()
    {
        $invoice = $this->createDocument('invoice');

        $bill = $this->dispatch(new CreateDocument(Document::factory()->bill()->items()->raw([
            'document_number' => $invoice->document_number,
        ])));

        $this->assertSame($invoice->document_number, $bill->document_number);
    }

    public function testItShouldGiveTheNextNumberToADocumentWhoseNumberWasTakenOnTheWay()
    {
        $request = Document::factory()->invoice()->items()->raw();

        $first = $this->dispatch(new CreateDocument($request));
        $second = $this->dispatch(new CreateDocument(Document::factory()->invoice()->items()->raw([
            'document_number' => $request['document_number'],
        ])));

        $this->assertSame($request['document_number'], $first->document_number);
        $this->assertNotSame($first->document_number, $second->document_number);
        $this->assertSame(1, Document::invoice()->where('document_number', $first->document_number)->count());
        $this->assertNotContains($this->nextDocumentNumber('invoice'), [$first->document_number, $second->document_number]);
    }

    public function testItShouldSkipMoreThanAHundredDocumentNumbersInUse()
    {
        $first = $this->createDocument('invoice');

        $this->pointSettingAt('invoice', $first->document_number);

        $start = (int) setting('invoice.number_next');
        $number = fn (int $next) => setting('invoice.number_prefix') . str_pad((string) $next, (int) setting('invoice.number_digit'), '0', STR_PAD_LEFT);

        // The numbers after the first one in use too, as when the next number was set back by hand
        $row = (array) DB::table('documents')->where('id', $first->id)->first();

        unset($row['id']);

        foreach (range(1, 149) as $i) {
            DB::table('documents')->insert(array_merge($row, ['document_number' => $number($start + $i)]));
        }

        $document = $this->dispatch(new CreateDocument(Document::factory()->invoice()->items()->raw([
            'document_number' => $first->document_number,
        ])));

        $this->assertSame($number($start + 150), $document->document_number);
    }

    public function testItShouldKeepTheNumberWhenTheNumberingGivesNoNewOne()
    {
        $taken_document = $this->createDocument('invoice');
        $taken_transaction = $this->createTransaction();

        $document_request = Document::factory()->invoice()->items()->raw(['document_number' => $taken_document->document_number]);
        $transaction_request = Transaction::factory()->income()->raw(['number' => $taken_transaction->number]);

        // A numbering of a module that gives the same number, or none, every time
        foreach ([$taken_document->document_number, ''] as $given) {
            $documents = $this->bindDocumentNumbering($given);
            $transactions = $this->bindTransactionNumbering($given === '' ? '' : $taken_transaction->number);

            $document = $this->dispatch(new CreateDocument($document_request));
            $transaction = $this->dispatch(new CreateTransaction($transaction_request));
            $clone = $taken_document->duplicate();

            $this->assertSame($taken_document->document_number, $document->document_number);
            $this->assertSame($taken_transaction->number, $transaction->number);
            $this->assertSame($given, $clone->document_number);

            // Set on once after the creation, and once more by the job and the copy for a number, not over and over
            $this->assertSame($given === '' ? 1 : 3, $documents->increased);
            $this->assertSame($given === '' ? 1 : 2, $transactions->increased);
        }
    }

    public function testItShouldKeepAFreeDocumentNumberTheUserTyped()
    {
        $this->post(route('invoices.store'), Document::factory()->invoice()->items()->raw(['document_number' => 'MY-INV-1']))
            ->assertOk();

        $this->assertTrue(Document::invoice()->where('document_number', 'MY-INV-1')->exists());
    }

    public function testItShouldRefuseADocumentNumberInUseOnTheFormAndTheApi()
    {
        $taken = $this->createDocument('invoice');

        $this->withExceptionHandling()
            ->postJson(route('invoices.store'), Document::factory()->invoice()->items()->raw(['document_number' => $taken->document_number]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('document_number');

        $this->api()
            ->postJson(route('api.documents.store'), Document::factory()->invoice()->items()->raw(['document_number' => $taken->document_number]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('document_number');

        $this->assertSame(1, Document::invoice()->where('document_number', $taken->document_number)->count());
    }

    public function testItShouldLetTheNumberOfADeletedDocumentBeUsedAgain()
    {
        $deleted = $this->createDocument('invoice');

        $this->dispatch(new DeleteDocument($deleted));

        $document = $this->dispatch(new CreateDocument(Document::factory()->invoice()->items()->raw([
            'document_number' => $deleted->document_number,
        ])));

        $this->assertSame($deleted->document_number, $document->document_number);
    }

    public function testItShouldGiveADuplicatedDocumentANewNumber()
    {
        $invoice = $this->createDocument('invoice');

        $this->pointSettingAt('invoice', $invoice->document_number);

        $this->get(route('invoices.duplicate', $invoice->id))
            ->assertRedirect();

        $this->assertSame(2, Document::invoice()->count());
        $this->assertUniqueNumbers(Document::invoice()->pluck('document_number')->all());
    }

    public function testItShouldGiveTheRecurringInvoicesNewNumbers()
    {
        Notification::fake();

        $this->dispatch(new CreateDocument(array_merge(
            Document::factory()->invoice()->items()->sent()->recurring()->raw(),
            ['recurring_started_at' => Date::today()->subDays(2), 'recurring_limit' => 'count', 'recurring_limit_count' => 20]
        )));

        $taken = $this->createDocument('invoice');

        $this->pointSettingAt('invoice', $taken->document_number);

        Date::setTestNow(Date::today());

        $this->artisan('recurring:check');

        // The command leaves the company it worked in
        $this->company->makeCurrent();

        $numbers = Document::invoice()->pluck('document_number')->all();

        $this->assertCount(4, $numbers);
        $this->assertContains($taken->document_number, $numbers);
        $this->assertUniqueNumbers($numbers);
    }

    public function testItShouldOnlyCountTheDocumentNumbersOfTheCompany()
    {
        $other = $this->createDocument('invoice');
        $other->forceFill(['company_id' => $this->company->id + 1000])->saveQuietly();

        $document = $this->dispatch(new CreateDocument(Document::factory()->invoice()->items()->raw([
            'document_number' => $other->document_number,
        ])));

        $this->assertSame($other->document_number, $document->document_number);
    }

    // The lock

    public function testItShouldNotLockTheNumbersByDefault()
    {
        $this->assertFalse(config('app.numbers.lock'));

        // A lock held by another request is not waited for, as the numbers are not locked
        config(['app.numbers.lock_wait' => 10]);

        $lock = Cache::lock('numbers-transactions-' . $this->company->id, 30);

        $this->assertTrue($lock->get());

        $started = microtime(true);

        $transaction = $this->createTransaction();

        $this->assertTrue($transaction->exists);
        $this->assertLessThan(5, microtime(true) - $started);
        $this->assertSame('done', Numbers::transaction('transactions', fn () => 'done'));

        $lock->release();
    }

    public function testItShouldNotWaitForItsOwnNumberLock()
    {
        $this->turnTheNumbersLockOn();

        $started = microtime(true);

        $result = Numbers::transaction('transactions', fn () => Numbers::transaction('transactions', fn () => 'done'));

        $this->assertSame('done', $result);
        $this->assertLessThan(5, microtime(true) - $started);
    }

    public function testItShouldWaitForTheNumberLockOfAnotherRequest()
    {
        $this->turnTheNumbersLockOn();

        // Two seconds, as the wait is counted in whole seconds
        config(['app.numbers.lock_wait' => 2]);

        $lock = Cache::lock('numbers-transactions-' . $this->company->id, 30);

        $this->assertTrue($lock->get());

        $started = microtime(true);

        // It waits until the lock is not free in time, then runs as it is
        $this->assertSame('done', Numbers::transaction('transactions', fn () => 'done'));
        $this->assertGreaterThanOrEqual(1, microtime(true) - $started);

        $lock->release();
    }

    public function testItShouldFreeTheNumberLockAfterACreation()
    {
        $this->turnTheNumbersLockOn();

        $taken = $this->createTransaction();
        $this->createDocument('invoice');

        foreach (['transactions', 'documents'] as $name) {
            $lock = Cache::lock('numbers-' . $name . '-' . $this->company->id, 5);

            $this->assertTrue($lock->get());

            $lock->release();
        }
    }

    public function testItShouldFreeTheNumberLockWhenTheCreationFails()
    {
        $this->turnTheNumbersLockOn();

        try {
            Numbers::transaction('transactions', function () {
                throw new \RuntimeException('Failed');
            });
        } catch (\RuntimeException $e) {
            //
        }

        $lock = Cache::lock('numbers-transactions-' . $this->company->id, 5);

        $this->assertTrue($lock->get());

        $lock->release();
    }

    public function testItShouldStillCreateWhenTheNumberLockIsNotFreeInTime()
    {
        $this->turnTheNumbersLockOn();

        config(['app.numbers.lock_wait' => 0]);

        // Another request holds the locks
        $transactions = Cache::lock('numbers-transactions-' . $this->company->id, 30);
        $documents = Cache::lock('numbers-documents-' . $this->company->id, 30);

        $this->assertTrue($transactions->get());
        $this->assertTrue($documents->get());

        $transaction = $this->createTransaction();
        $document = $this->createDocument('invoice');

        $this->assertTrue($transaction->exists);
        $this->assertTrue($document->exists);

        $transactions->release();
        $documents->release();
    }

    public function testItShouldStillCreateWithACacheThatDoesNotLock()
    {
        $this->turnTheNumbersLockOn();

        Cache::extend('without-locks', fn ($app) => Cache::repository(new class implements Store {
            public function get($key) { return null; }
            public function many(array $keys) { return array_fill_keys($keys, null); }
            public function put($key, $value, $seconds) { return true; }
            public function putMany(array $values, $seconds) { return true; }
            public function increment($key, $value = 1) { return $value; }
            public function decrement($key, $value = 1) { return -$value; }
            public function forever($key, $value) { return true; }
            public function forget($key) { return true; }
            public function flush() { return true; }
            public function getPrefix() { return ''; }
        }));

        config(['cache.stores.without-locks' => ['driver' => 'without-locks']]);

        Cache::setDefaultDriver('without-locks');

        $transaction = $this->createTransaction();
        $document = $this->createDocument('invoice');

        $this->assertTrue($transaction->exists);
        $this->assertTrue($document->exists);

        Cache::setDefaultDriver('array');
    }

    // Helpers

    protected function createTransaction(): Transaction
    {
        return $this->dispatch(new CreateTransaction(Transaction::factory()->income()->raw()));
    }

    protected function createDocument(string $type, array $attributes = []): Document
    {
        return $this->dispatch(new CreateDocument(Document::factory()->$type()->items()->raw($attributes)));
    }

    protected function nextTransactionNumber(): string
    {
        return app(TransactionNumber::class)->getNextNumber('income', '', null);
    }

    protected function nextDocumentNumber(string $type): string
    {
        return app(DocumentNumber::class)->getNextNumber($type, null);
    }

    protected function turnTheNumbersLockOn(): void
    {
        config(['app.numbers.lock' => true]);
    }

    protected function bindDocumentNumbering(string $number): DocumentNumber
    {
        $numbering = new class($number) implements DocumentNumber {
            public int $increased = 0;

            public function __construct(public string $number) {}

            public function getNextNumber(string $type, ?Contact $contact): string { return $this->number; }

            public function increaseNextNumber(string $type, ?Contact $contact): void { $this->increased++; }
        };

        app()->instance(DocumentNumber::class, $numbering);

        return $numbering;
    }

    protected function bindTransactionNumbering(string $number): TransactionNumber
    {
        $numbering = new class($number) implements TransactionNumber {
            public int $increased = 0;

            public function __construct(public string $number) {}

            public function getNextNumber(string $type, string $suffix, ?Contact $contact): string { return $this->number; }

            public function increaseNextNumber(string $type, string $suffix, ?Contact $contact): void { $this->increased++; }
        };

        app()->instance(TransactionNumber::class, $numbering);

        return $numbering;
    }

    protected function setSettings(string $group, array $values): void
    {
        foreach ($values as $key => $value) {
            setting([$group . '.' . $key => $value]);
        }

        setting()->save();
    }

    /**
     * As when another request had used the number but not set the next one yet: the next number is
     * the one in use again.
     */
    protected function pointSettingAt(string $group, string $number): void
    {
        $next = (int) substr($number, strlen((string) setting($group . '.number_prefix')));

        $this->setSettings($group, ['number_next' => $next]);

        $this->assertSame($number, $this->numberOfTheSetting($group));
    }

    /**
     * The number the setting points at, without skipping the ones in use.
     */
    protected function numberOfTheSetting(string $group): string
    {
        return setting($group . '.number_prefix') . str_pad((string) setting($group . '.number_next'), (int) setting($group . '.number_digit'), '0', STR_PAD_LEFT);
    }

    protected function assertUniqueNumbers(array $numbers): void
    {
        $this->assertSame(count($numbers), count(array_unique($numbers)), 'Duplicate numbers: ' . implode(', ', $numbers));
    }

    protected function api(): self
    {
        return $this->withExceptionHandling()->withHeaders([
            'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
        ]);
    }
}
