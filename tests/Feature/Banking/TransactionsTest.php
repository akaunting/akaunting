<?php

namespace Tests\Feature\Banking;

use App\Exports\Banking\Transactions as Export;
use App\Jobs\Banking\CreateTransaction;
use App\Jobs\Document\CreateDocument;
use App\Notifications\Banking\Transaction as Notification;
use App\Models\Banking\Transaction;
use App\Models\Document\Document;
use App\Models\Setting\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Feature\FeatureTestCase;

class TransactionsTest extends FeatureTestCase
{
    public function testItShouldSeeTransactionListPage()
    {
        $this->loginAs()
            ->get(route('transactions.index'))
            ->assertStatus(200)
            ->assertSeeText(trans_choice('general.transactions', 2));
    }

    public function testItShouldSeeTransactionListPageWithDocumentTransactions()
    {
        $invoice = $this->createInvoice();

        $request = Transaction::factory()->income()->raw([
            'contact_id' => $invoice->contact_id,
            'document_id' => $invoice->id,
            'amount' => $invoice->amount,
            'currency_code' => $invoice->currency_code,
            'currency_rate' => $invoice->currency_rate,
        ]);

        $this->dispatch(new CreateTransaction($request));

        $this->loginAs()
            ->get(route('transactions.index'))
            ->assertStatus(200)
            ->assertSeeText($invoice->document_number);
    }

    /**
     * The Document column of the list sorts through the "document" relation. The number used to be read from the
     * transactions table, which has no such column, so the page failed with an SQL error (Sentry 1V0S).
     */
    public function testItShouldSortTransactionListByDocumentNumber()
    {
        $this->loginAs();

        foreach (['INV-0992', 'INV-0239', 'INV-1117'] as $document_number) {
            // Sent, as the factory adds payments of its own to a partial or paid invoice
            $invoice = Document::factory()->invoice()->sent()->create([
                'company_id' => $this->company->id,
                'document_number' => $document_number,
            ]);

            Transaction::factory()->income()->create([
                'company_id' => $this->company->id,
                'contact_id' => $invoice->contact_id,
                'document_id' => $invoice->id,
            ]);
        }

        $sorted = fn (string $direction) => $this->get(route('transactions.index', [
            'sort' => 'document.document_number',
            'direction' => $direction,
        ]));

        $numbers = fn ($transactions) => $transactions->getCollection()
            ->whereNotNull('document_id')
            ->map(fn ($transaction) => $transaction->document->document_number)
            ->values()
            ->all();

        $sorted('asc')
            ->assertStatus(200)
            ->assertViewHas('transactions', fn ($transactions) => $numbers($transactions) === ['INV-0239', 'INV-0992', 'INV-1117']);

        $sorted('desc')
            ->assertStatus(200)
            ->assertViewHas('transactions', fn ($transactions) => $numbers($transactions) === ['INV-1117', 'INV-0992', 'INV-0239']);
    }

    public function testItShouldSeeTransactionShowPage()
    {
        $request = $this->getRequest();

        $transaction = $this->dispatch(new CreateTransaction($request));

        $this->loginAs()
            ->get(route('transactions.show', $transaction->id))
            ->assertStatus(200)
            ->assertSee($transaction->contact->email);
    }

    public function testItShouldSeeTransactionCreatePage()
    {
        $this->loginAs()
            ->get(route('transactions.create', ['type' => 'income']))
            ->assertStatus(200)
            ->assertSeeText(trans('general.title.new', ['type' => trans_choice('general.incomes', 1)]));
    }

   public function testItShouldCreateTransaction()
    {
        $request = $this->getRequest();

        $this->loginAs()
            ->post(route('transactions.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('transactions', $request);
    }

    public function testItShouldCreateTransactionWithIsoDateThroughApi()
    {
        $request = $this->getRequest();
        $request['paid_at'] = '2025-12-22 00:00:00';

        $this->withHeaders([
                'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
            ])
            ->postJson(route('api.transactions.store'), $request)
            ->assertStatus(201);

        $transaction = Transaction::where('number', $request['number'])->firstOrFail();

        $this->assertSame('2025-12-22', $transaction->paid_at->format('Y-m-d'));
    }

    public function testItShouldNotCreateTransactionWithInvalidRelationsThroughApi()
    {
        $category = Category::factory()->income()->enabled()->create();
        $category->delete();

        $request = $this->getRequest();
        $request['account_id'] = 99999;
        $request['category_id'] = $category->id;
        $request['contact_id'] = 99999;

        $this->withExceptionHandling()
            ->withHeaders([
                'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
            ])
            ->postJson(route('api.transactions.store'), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'account_id' => trans('validation.exists', ['attribute' => 'account id']),
                'category_id' => trans('validation.exists', ['attribute' => 'category id']),
                'contact_id' => trans('validation.exists', ['attribute' => 'contact id']),
            ]);

        $this->assertDatabaseMissing('transactions', ['number' => $request['number']]);
    }

    public function testItShouldCreateTransactionWithRecurring()
    {
        $request = $this->getRequest(true);

        $this->loginAs()
            ->post(route('recurring-transactions.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('transactions', [
            'type' => 'income-recurring',
            'paid_at' => $request['recurring_started_at'],
            'amount' => $request['amount'],
        ]);
    }

    public function testItShouldSendTransactionEmail()
    {
        NotificationFacade::fake();

        $transaction = $this->dispatch(new CreateTransaction($this->getRequest()));

        $this->loginAs()
            ->post(route('modals.transactions.emails.store', $transaction->id), $this->getEmailRequest($transaction))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        NotificationFacade::assertSentTo($transaction->contact, Notification::class);
    }

    public function testItShouldOpenTheSignedLinkOfTheTransactionEmail()
    {
        $transaction = $this->dispatch(new CreateTransaction($this->getRequest()));

        $notification = new Notification($transaction, config('type.transaction.' . $transaction->type . '.email_template'));

        // {payment_guest_link}, {payment_admin_link} and {payment_portal_link}
        [, , $guest, $admin, $portal] = $notification->getTagsReplacement();

        $this->assertStringNotContainsString('transaction=', $guest);
        $this->assertStringEndsWith('/' . $transaction->company_id . '/banking/transactions/' . $transaction->id, $admin);
        $this->assertStringEndsWith('/' . $transaction->company_id . '/portal/payments/' . $transaction->id, $portal);

        $this->get($guest)->assertOk()->assertSee($transaction->contact->name);
    }

    public function testItShouldHitRateLimitForSendTransactionEmail()
    {
        NotificationFacade::fake();

        $limit_per_minute = (int) config('app.throttles.email.minute');

        $transaction = $this->dispatch(new CreateTransaction($this->getRequest()));

        for ($i = 0; $i < $limit_per_minute; $i++) {
            $this->loginAs()
                ->post(route('modals.transactions.emails.store', $transaction->id), $this->getEmailRequest($transaction));
        }

        $this->loginAs()
            ->post(route('modals.transactions.emails.store', $transaction->id), $this->getEmailRequest($transaction))
            ->assertJson([
                'success' => false,
            ]);

        NotificationFacade::assertSentTimes(Notification::class, $limit_per_minute);
    }

    public function testItShouldSeeTransactionUpdatePage()
    {
        $request = $this->getRequest();

        $transaction = $this->dispatch(new CreateTransaction($request));

        $this->loginAs()
            ->get(route('transactions.edit', $transaction->id))
            ->assertStatus(200)
            ->assertSee($transaction->amount);
    }

    public function testItShouldUpdateTransaction()
    {
        $request = $this->getRequest();

        $transaction = $this->dispatch(new CreateTransaction($request));

        $request['amount'] = $this->faker->randomFloat(2, 1, 1000);

        $this->loginAs()
            ->patch(route('transactions.update', $transaction->id), $request)
            ->assertStatus(200)
            ->assertSee($request['amount']);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('transactions', $request);
    }

    public function testItShouldDeleteTransaction()
    {
        $request = $this->getRequest();

        $transaction = $this->dispatch(new CreateTransaction($request));

        $this->loginAs()
            ->delete(route('transactions.destroy', $transaction->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted('transactions', $request);
    }

    public function testItShouldExportTransactions()
    {
        $count = 5;
        Transaction::factory()->income()->count($count)->create();

        Excel::fake();

        $this->loginAs()
            ->get(route('transactions.export'))
            ->assertStatus(200);

        Excel::matchByRegex();

        Excel::assertDownloaded(
            '/' . str()->filename(trans_choice('general.transactions', 2)) . '-\d{10}\.xlsx/',
            function (Export $export) use ($count) {
                // Assert that the correct export is downloaded.
                return $export->collection()->count() === $count;
            }
        );
    }

    public function testItShouldExportSelectedTransactions()
    {
        $create_count = 5;
        $select_count = 3;

        $transactions = Transaction::factory()->income()->count($create_count)->create();

        Excel::fake();

        $this->loginAs()
            ->post(
                route('bulk-actions.action', ['group' => 'banking', 'type' => 'transactions']),
                ['handle' => 'export', 'selected' => $transactions->take($select_count)->pluck('id')->toArray()]
            )
            ->assertStatus(200);

        Excel::matchByRegex();

        Excel::assertDownloaded(
            '/' . str()->filename(trans_choice('general.transactions', 2)) . '-\d{10}\.xlsx/',
            function (Export $export) use ($select_count) {
                return $export->collection()->count() === $select_count;
            }
        );
    }

    public function testItShouldImportTransactions()
    {
        Excel::fake();

        $this->loginAs()
            ->post(
                route('transactions.import'),
                [
                    'import' => UploadedFile::fake()->createWithContent(
                        'transactions.xlsx',
                        File::get(public_path('files/import/transactions.xlsx'))
                    ),
                ]
            )
            ->assertStatus(200);

        Excel::assertImported('transactions.xlsx');

        $this->assertFlashLevel('success');
    }

    public function testItShouldNotCreateRecurringWithAnInvalidFrequency()
    {
        $request = $this->getRequest(true);
        $request['recurring_frequency'] = 'invalid';

        $this->loginAs()
            ->withExceptionHandling()
            ->post(route('recurring-transactions.store'), $request)
            ->assertSessionHasErrors(['recurring_frequency']);

        $this->assertDatabaseMissing('recurring', ['frequency' => 'invalid']);
    }

    public function testItShouldNotImportRecurringWithAnInvalidFrequency()
    {
        $book = IOFactory::load(public_path('files/import/recurring-transactions.xlsx'));
        $book->getSheetByName('recurring')->setCellValue('C2', 'invalid');

        $path = tempnam(sys_get_temp_dir(), 'import');
        IOFactory::createWriter($book, 'Xlsx')->save($path);
        $content = file_get_contents($path);
        unlink($path);

        $this->loginAs()
            ->post(route('recurring-transactions.import'), [
                'import' => UploadedFile::fake()->createWithContent('recurring-transactions.xlsx', $content),
            ])
            ->assertOk();

        $this->assertFlashLevel('danger');
        $this->assertStringContainsString('frequency', session('flash_notification')->first()->message);

        // None of the sheets is saved, not only the one of the schedules
        $this->assertDatabaseCount('recurring', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function getRequest($recurring = false)
    {
        $factory = Transaction::factory();

        $factory = $recurring ? $factory->income()->recurring() : $factory->income();

        return $factory->raw();
    }

    public function getEmailRequest($transaction)
    {
        $email_template = config('type.transaction.' . $transaction->type . '.email_template');

        $notification = new Notification($transaction, $email_template, true);

        return [
            'transaction_id'    => $transaction->id,
            'to'                => [$transaction->contact->email],
            'subject'           => $notification->getSubject(),
            'body'              => $notification->getBody(),
        ];
    }

    private function createInvoice(): Document
    {
        $request = Document::factory()->invoice()->items()->raw([
            'status' => 'sent',
        ]);

        return $this->dispatch(new CreateDocument($request));
    }
}
