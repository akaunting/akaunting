<?php

namespace Tests\Feature\Purchases;

use App\Exports\Purchases\Bills\Bills as Export;
use App\Jobs\Banking\CreateBankingDocumentTransaction;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Document\UpdateDocument;
use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Feature\FeatureTestCase;

class BillsTest extends FeatureTestCase
{
    public function testItShouldUseVendorPaymentTemplateForBillPayments()
    {
        $email_template = config('type.document.' . Document::BILL_TYPE . '.transaction.email_template');

        $this->assertEquals('payment_made_vendor', $email_template);
        $this->assertNotEquals('invoice_payment_customer', $email_template);
    }

    public function testItShouldSeeBillListPage()
    {
        $this->loginAs()
            ->get(route('bills.index'))
            ->assertStatus(200)
            ->assertSeeText(trans_choice('general.bills', 2));
    }

    public function testItShouldShowTheAmountDueInTheListPreview()
    {
        // The factory picks a random status, and a paid bill accepts no more payments
        $request = Document::factory()->bill()->items()->received()->raw();
        $request['items'][0]['price'] = 100;
        $request['items'][0]['tax_ids'] = [];

        $bill = $this->dispatch(new CreateDocument($request));

        $this->dispatch(new CreateBankingDocumentTransaction($bill, [
            'type' => Transaction::EXPENSE_TYPE,
            'amount' => 25,
            'paid_at' => $bill->issued_at,
            'currency_code' => $bill->currency_code,
            'currency_rate' => $bill->currency_rate,
        ]));

        $bill = $bill->fresh();

        $this->assertEquals(100, $bill->amount);
        $this->assertEquals(75, $bill->amount_due);

        $html = $this->loginAs()
            ->get(route('bills.index'))
            ->assertOk()
            ->getContent();

        // The preview of this bill only
        $start = strpos($html, 'id="tooltip-information-' . $bill->id . '"');

        $this->assertNotFalse($start);

        $html = substr($html, $start, strpos($html, '</ul>', $start) - $start);
        $money = fn ($amount) => trim((string) $this->blade('<x-money :amount="$amount" :currency="$currency" />', ['amount' => $amount, 'currency' => $bill->currency_code]));

        // What follows the "Due" label is the amount still due, not the bill's total
        $after_due = substr($html, strrpos($html, trans('general.due')));

        $this->assertStringContainsString($money($bill->amount_due), $after_due);
        $this->assertStringNotContainsString($money($bill->amount), $after_due);
    }

    public function testItShouldSeeBillShowPage()
    {
        $request = $this->getRequest();

        $bill = $this->dispatch(new CreateDocument($request));

        $this->loginAs()
            ->get(route('bills.show', $bill->id))
            ->assertStatus(200)
            ->assertSee($bill->contact_email);
    }

    public function testItShouldSeeBillCreatePage()
    {
        $this->loginAs()
            ->get(route('bills.create'))
            ->assertStatus(200)
            ->assertSeeText(trans('general.title.new', ['type' => trans_choice('general.bills', 1)]));
    }

    public function testItShouldCreateBill()
    {
        $request = $this->getRequest();

        $this->loginAs()
            ->post(route('bills.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('documents', [
            'document_number' => $request['document_number'],
        ]);
    }

    public function testItShouldNotCreateBillWithInvalidRelationsThroughApi()
    {
        $request = $this->getRequest();
        $request['contact_id'] = 99999;
        $request['category_id'] = 99999;

        $this->withExceptionHandling()
            ->withHeaders([
                'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
            ])
            ->postJson(route('api.documents.store', ['search' => 'type:bill']), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'contact_id' => trans('validation.exists', ['attribute' => 'contact id']),
                'category_id' => trans('validation.exists', ['attribute' => 'category id']),
            ]);

        $this->assertDatabaseMissing('documents', ['document_number' => $request['document_number']]);
    }

    public function testItShouldCreateBillWithAttachment()
    {
        Storage::fake('uploads');
        Carbon::setTestNow(Carbon::create(2021, 05, 15));

        $file = new UploadedFile(
            base_path('public/img/empty_pages/bills.png'),
            'bills.png',
            'image/png',
            null,
            true
        );

        $request = $this->getRequest();
        $request['attachment'] = [$file];

        $this->loginAs()
            ->post(route('bills.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        Storage::disk('uploads')->assertExists('2021/05/15/1/bills/bills.png');

        $this->assertDatabaseHas('documents', [
            'document_number' => $request['document_number']
        ]);

        $this->assertDatabaseHas('mediables', [
            'mediable_type' => Document::class,
            'tag'           => 'attachment',
        ]);

        $this->assertDatabaseHas('media', [
            'disk'           => 'uploads',
            'directory'      => '2021/05/15/1/bills',
            'filename'       => 'bills',
            'extension'      => 'png',
            'mime_type'      => 'image/png',
            'aggregate_type' => 'image',
        ]);
    }

    public function testItShouldCreateBillWithRecurring()
    {
        $request = $this->getRequest(true);

        $this->loginAs()
            ->post(route('recurring-bills.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('documents', [
            'type' => Document::BILL_RECURRING_TYPE,
            'document_number' => $request['document_number'],
        ]);
    }

    public function testItShouldSeeBillUpdatePage()
    {
        $request = $this->getRequest();

        $bill = $this->dispatch(new CreateDocument($request));

        $this->loginAs()
            ->get(route('bills.edit', $bill->id))
            ->assertStatus(200)
            ->assertSee($bill->contact_email);
    }

    public function testItShouldUpdateBill()
    {
        $request = $this->getRequest();

        $bill = $this->dispatch(new CreateDocument($request));

        $request['contact_email'] = $this->faker->safeEmail;

        $this->loginAs()
            ->patch(route('bills.update', $bill->id), $request)
            ->assertStatus(200)
            ->assertSee($request['contact_email']);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('documents', [
            'document_number' => $request['document_number'],
            'contact_email' => $request['contact_email'],
        ]);
    }

    public function testItShouldDeleteBill()
    {
        $request = $this->getRequest();

        $bill = $this->dispatch(new CreateDocument($request));

        $this->loginAs()
            ->delete(route('bills.destroy', $bill->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted('documents', [
            'document_number' => $request['document_number'],
        ]);
    }

    public function testItShouldExportBills()
    {
        $count = 5;
        Document::factory()->bill()->count($count)->create();

        Excel::fake();

        $this->loginAs()
            ->get(route('bills.export'))
            ->assertStatus(200);

        Excel::matchByRegex();

        Excel::assertDownloaded(
            '/' . str()->filename(trans_choice('general.bills', 2)) . '-\d{10}\.xlsx/',
            function (Export $export) use ($count) {
                // Assert that the correct export is downloaded.
                return $export->sheets()[0]->collection()->count() === $count;
            }
        );
    }

    /**
     * The file the export of the recurring bills downloads: the schedules first, then the bills and their lines,
     * all of them of the recurring bills only, and the file is imported back.
     */
    public function testItShouldExportRecurringBills()
    {
        $this->loginAs();

        // Not on the list, so in none of the sheets; made first, so the ids of the documents are not the ones of
        // their schedules
        $this->dispatch(new CreateDocument($this->getRequest()));

        $recurring = $this->dispatch(new CreateDocument($this->getRequest(true)));

        $this->assertNotEquals($recurring->id, $recurring->recurring->id);

        $response = $this->get(route('recurring-bills.export'))->assertOk();

        $content = file_get_contents($response->baseResponse->getFile()->getPathname());

        $path = tempnam(sys_get_temp_dir(), 'export');
        file_put_contents($path, $content);
        $book = IOFactory::load($path);
        unlink($path);

        $this->assertSame([
            'recurring',
            'recurring_bills',
            'recurring_bill_items',
            'recurring_bill_item_taxes',
            'recurring_bill_histories',
            'recurring_bill_totals',
        ], $book->getSheetNames());

        // The numbers in a sheet, one for each row
        $numbers = function ($title) use ($book) {
            $rows = $book->getSheetByName($title)->toArray();
            $column = array_search('bill_number', array_shift($rows));

            return array_values(array_filter(array_column($rows, $column)));
        };

        $number = $recurring->document_number;

        $this->assertSame([$number], $numbers('recurring'));
        $this->assertSame([$number], $numbers('recurring_bills'));
        $this->assertSame(array_fill(0, $recurring->items()->count(), $number), $numbers('recurring_bill_items'));
        $this->assertSame(array_fill(0, $recurring->totals()->count(), $number), $numbers('recurring_bill_totals'));
        $this->assertSame([$number], array_values(array_unique($numbers('recurring_bill_histories'))));

        $items = $recurring->items()->count();
        $frequency = $recurring->recurring->frequency;

        $this->dispatch(new DeleteDocument($recurring));

        $this->post(route('recurring-bills.import'), [
            'import' => UploadedFile::fake()->createWithContent('recurring-bills.xlsx', $content),
        ])->assertOk();

        $this->assertFlashLevel('success');

        $imported = Document::where('type', $recurring->type)->where('document_number', $number)->first();

        $this->assertNotNull($imported);
        $this->assertSame($items, $imported->items()->count());
        $this->assertSame($frequency, $imported->recurring->frequency);
    }
    public function testItShouldExportSelectedBills()
    {
        $create_count = 5;
        $select_count = 3;

        $bills = Document::factory()->bill()->count($create_count)->create();

        Excel::fake();

        $this->loginAs()
            ->post(
                route('bulk-actions.action', ['group' => 'purchases', 'type' => 'bills']),
                ['handle' => 'export', 'selected' => $bills->take($select_count)->pluck('id')->toArray()]
            )
            ->assertStatus(200);

        Excel::matchByRegex();

        Excel::assertDownloaded(
            '/' . str()->filename(trans_choice('general.bills', 2)) . '-\d{10}\.xlsx/',
            function (Export $export) use ($select_count) {
                return $export->sheets()[0]->collection()->count() === $select_count;
            }
        );
    }

    public function testItShouldImportBills()
    {
        Excel::fake();

        $this->loginAs()
            ->post(
                route('bills.import'),
                [
                    'import' => UploadedFile::fake()->createWithContent(
                        'bills.xlsx',
                        File::get(public_path('files/import/bills.xlsx'))
                    ),
                ]
            )
            ->assertStatus(200);

        Excel::assertImported('bills.xlsx');

        $this->assertFlashLevel('success');
    }

    public function testItShouldUpdateTransactionContactWhenBillVendorChanges()
    {
        $vendorA = Contact::factory()->vendor()->enabled()->create();
        $vendorB = Contact::factory()->vendor()->enabled()->create();

        $request = $this->getRequest();
        $request['status']        = 'draft';
        $request['contact_id']    = $vendorA->id;
        $request['contact_name']  = $vendorA->name;
        $request['contact_email'] = $vendorA->email;

        $bill = $this->dispatch(new CreateDocument($request));

        // Non-reconciled transaction — must follow the new contact
        $transaction = Transaction::factory()->expense()->create([
            'document_id' => $bill->id,
            'contact_id'  => $vendorA->id,
            'reconciled'  => 0,
        ]);

        $request['contact_id']    = $vendorB->id;
        $request['contact_name']  = $vendorB->name;
        $request['contact_email'] = $vendorB->email;

        $this->dispatch(new UpdateDocument($bill, $request));

        $transaction->refresh();

        $this->assertEquals($vendorB->id, $transaction->contact_id);
    }

    public function testItShouldThrowWhenChangingContactOnBillWithReconciledTransaction()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessageMatches('/reconciled/i');

        $vendorA = Contact::factory()->vendor()->enabled()->create();
        $vendorB = Contact::factory()->vendor()->enabled()->create();

        $request = $this->getRequest();
        $request['status']        = 'draft';
        $request['contact_id']    = $vendorA->id;
        $request['contact_name']  = $vendorA->name;
        $request['contact_email'] = $vendorA->email;

        $bill = $this->dispatch(new CreateDocument($request));

        // Any reconciled transaction on the bill must block the contact change
        Transaction::factory()->expense()->create([
            'document_id' => $bill->id,
            'contact_id'  => $vendorA->id,
            'reconciled'  => 1,
        ]);

        $request['contact_id']    = $vendorB->id;
        $request['contact_name']  = $vendorB->name;
        $request['contact_email'] = $vendorB->email;

        $this->dispatch(new UpdateDocument($bill, $request));
    }

    public function testItShouldNotCreateRecurringWithAnInvalidFrequency()
    {
        $request = $this->getRequest(true);
        $request['recurring_frequency'] = 'invalid';

        $this->loginAs()
            ->withExceptionHandling()
            ->post(route('recurring-bills.store'), $request)
            ->assertSessionHasErrors(['recurring_frequency']);

        $this->assertDatabaseMissing('recurring', ['frequency' => 'invalid']);
    }

    public function testItShouldNotImportRecurringWithAnInvalidFrequency()
    {
        $book = IOFactory::load(public_path('files/import/recurring-bills.xlsx'));
        $book->getSheetByName('recurring')->setCellValue('C2', 'invalid');

        $path = tempnam(sys_get_temp_dir(), 'import');
        IOFactory::createWriter($book, 'Xlsx')->save($path);
        $content = file_get_contents($path);
        unlink($path);

        $this->loginAs()
            ->post(route('recurring-bills.import'), [
                'import' => UploadedFile::fake()->createWithContent('recurring-bills.xlsx', $content),
            ])
            ->assertOk();

        $this->assertFlashLevel('danger');
        $this->assertStringContainsString('frequency', session('flash_notification')->first()->message);

        // None of the sheets is saved, not only the one of the schedules
        $this->assertDatabaseCount('recurring', 0);
        $this->assertDatabaseCount('documents', 0);
    }

    public function getRequest($recurring = false)
    {
        $factory = Document::factory();

        $factory = $recurring ? $factory->bill()->items()->recurring() : $factory->bill()->items();

        return $factory->raw();
    }
}
