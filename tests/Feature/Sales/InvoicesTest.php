<?php

namespace Tests\Feature\Sales;

use App\Exports\Sales\Invoices\Invoices as Export;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Models\Common\Contact;
use App\Models\Common\ContactPerson;
use App\Models\Document\Document;
use App\Notifications\Sale\Invoice as Notification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Feature\FeatureTestCase;

class InvoicesTest extends FeatureTestCase
{
    public function testItShouldSeeInvoiceListPage()
    {
        $this->loginAs()
            ->get(route('invoices.index'))
            ->assertStatus(200)
            ->assertSeeText(trans_choice('general.invoices', 2));
    }

    public function testItShouldSortInvoiceListByDocumentNumber()
    {
        $this->loginAs();

        $document_numbers = [
            'INV-0992',
            'INV-0799',
            'INV-0792',
            'INV-0733',
            'INV-0488',
            'INV-0351',
            'INV-0239',
            'INV-1117',
            'INV-1185',
        ];

        foreach ($document_numbers as $document_number) {
            Document::factory()->invoice()->create([
                'company_id' => $this->company->id,
                'document_number' => $document_number,
            ]);
        }

        $this->get(route('invoices.index', ['list_records' => 'all']))
            ->assertStatus(200)
            ->assertViewHas('invoices', function ($invoices) {
                $document_numbers = $invoices->getCollection()
                    ->whereIn('document_number', [
                        'INV-0992',
                        'INV-0799',
                        'INV-0792',
                        'INV-0733',
                        'INV-0488',
                        'INV-0351',
                        'INV-0239',
                        'INV-1117',
                        'INV-1185',
                    ])
                    ->pluck('document_number')
                    ->all();

                return $document_numbers === [
                    'INV-1185',
                    'INV-1117',
                    'INV-0992',
                    'INV-0799',
                    'INV-0792',
                    'INV-0733',
                    'INV-0488',
                    'INV-0351',
                    'INV-0239',
                ];
            });

        $this->get(route('invoices.index', [
            'list_records' => 'all',
            'sort' => 'document_number',
            'direction' => 'asc',
        ]))
            ->assertStatus(200)
            ->assertViewHas('invoices', function ($invoices) {
                $document_numbers = $invoices->getCollection()
                    ->whereIn('document_number', [
                        'INV-0992',
                        'INV-0799',
                        'INV-0792',
                        'INV-0733',
                        'INV-0488',
                        'INV-0351',
                        'INV-0239',
                        'INV-1117',
                        'INV-1185',
                    ])
                    ->pluck('document_number')
                    ->all();

                return $document_numbers === [
                    'INV-0239',
                    'INV-0351',
                    'INV-0488',
                    'INV-0733',
                    'INV-0792',
                    'INV-0799',
                    'INV-0992',
                    'INV-1117',
                    'INV-1185',
                ];
            });
    }

    public function testItShouldShowOnlyUnpaidInvoicesOnUnpaidTab()
    {
        $this->loginAs();

        foreach (['sent', 'viewed', 'partial', 'paid', 'draft'] as $status) {
            Document::factory()->invoice()->create([
                'company_id' => $this->company->id,
                'status' => $status,
            ]);
        }

        $this->get(route('invoices.index'))
            ->assertStatus(200)
            ->assertViewHas('invoices', function ($invoices) {
                return $invoices->getCollection()
                    ->pluck('status')
                    ->sort()
                    ->values()
                    ->all() === ['partial', 'sent', 'viewed'];
            });
    }

    public function testItShouldPreloadCustomerEmailCountOnInvoiceListPage()
    {
        $this->loginAs();

        $customers = Contact::factory()->customer()->count(3)->create([
            'company_id' => $this->company->id,
        ]);

        foreach ($customers as $customer) {
            ContactPerson::create([
                'company_id' => $this->company->id,
                'type' => 'customer',
                'contact_id' => $customer->id,
                'name' => 'Contact Person',
                'email' => 'customer' . $customer->id . '@example.com',
                'phone' => '123-456-7890',
            ]);

            Document::factory()->invoice()->create([
                'company_id' => $this->company->id,
                'contact_id' => $customer->id,
            ]);
        }

        $this->get(route('invoices.index'))
            ->assertStatus(200)
            ->assertViewHas('invoices', function ($invoices) {
                foreach ($invoices as $invoice) {
                    if (! $invoice->contact) {
                        continue;
                    }

                    $this->assertTrue(
                        isset($invoice->contact->contact_persons_with_email_count),
                        'Invoice list should preload contact_persons_with_email_count for customer contacts.'
                    );
                }

                return true;
            });
    }

    public function testItShouldSeeInvoiceShowPage()
    {
        $request = $this->getRequest();

        $invoice = $this->dispatch(new CreateDocument($request));

        $this->loginAs()
            ->get(route('invoices.show', $invoice->id))
            ->assertStatus(200)
            ->assertSee($invoice->contact_email);
    }

    public function testItShouldSeeInvoiceCreatePage()
    {
        $this->loginAs()
            ->get(route('invoices.create'))
            ->assertStatus(200)
            ->assertSeeText(trans('general.title.new', ['type' => trans_choice('general.invoices', 1)]));
    }

    public function testItShouldCreateInvoice()
    {
        $request = $this->getRequest();

        $this->loginAs()
            ->post(route('invoices.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('documents', [
            'document_number' => $request['document_number'],
        ]);
    }

    public function testItShouldCreateInvoiceWithIsoDatesFromWebForm()
    {
        $request = $this->getRequest();
        $request['issued_at'] = '2025-12-22 00:00:00';
        $request['due_at'] = '2025-12-29 00:00:00';

        $this->loginAs()
            ->post(route('invoices.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $document = \App\Models\Document\Document::where('document_number', $request['document_number'])->firstOrFail();

        $this->assertSame('2025-12-22', $document->issued_at->format('Y-m-d'));
        $this->assertSame('2025-12-29', $document->due_at->format('Y-m-d'));
    }

    public function testItShouldNotCreateInvoiceWithInvalidRelationsThroughApi()
    {
        $request = $this->getRequest();
        $request['contact_id'] = 99999;
        $request['category_id'] = 99999;

        $this->withExceptionHandling()
            ->withHeaders([
                'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
            ])
            ->postJson(route('api.documents.store', ['search' => 'type:invoice']), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'contact_id' => trans('validation.exists', ['attribute' => 'contact id']),
                'category_id' => trans('validation.exists', ['attribute' => 'category id']),
            ]);

        $this->assertDatabaseMissing('documents', ['document_number' => $request['document_number']]);
    }

    public function testItShouldNotCreatePaidInvoiceThroughApi()
    {
        foreach (['paid', 'partial'] as $status) {
            $request = array_merge($this->getRequest(), ['status' => $status]);

            $this->api()
                ->postJson(route('api.documents.store', ['search' => 'type:invoice']), $request)
                ->assertStatus(422)
                ->assertJsonValidationErrors(['status' => trans('documents.messages.paid_by_payments')]);

            $this->assertDatabaseMissing('documents', ['document_number' => $request['document_number']]);
        }

        $request = array_merge($this->getRequest(), ['status' => 'sent']);

        $this->api()
            ->postJson(route('api.documents.store', ['search' => 'type:invoice']), $request)
            ->assertStatus(201);

        $this->assertDatabaseHas('documents', ['document_number' => $request['document_number'], 'status' => 'sent']);
    }

    public function testItShouldReturnTheTextsOfTheInvoiceThroughApi()
    {
        $texts = [
            'title' => 'Tax Invoice',
            'subheading' => 'Main office',
            'notes' => 'Thank you',
            'footer' => 'Payable within 30 days',
        ];

        $request = array_merge($this->getRequest(), $texts, ['status' => 'sent']);

        $response = $this->api()
            ->postJson(route('api.documents.store', ['search' => 'type:invoice']), $request)
            ->assertStatus(201);

        $this->api()
            ->getJson(route('api.documents.show', [$response->json('data.id'), 'search' => 'type:invoice']))
            ->assertOk()
            ->assertJson(['data' => $texts]);
    }

    public function testItShouldKeepOnlyThePaidStatusAnInvoiceHasThroughApi()
    {
        $request = array_merge($this->getRequest(), ['status' => 'sent']);

        $invoice = $this->dispatch(new CreateDocument($request));

        $update = fn (string $status, array $changes = []) => $this->api()->patchJson(
            route('api.documents.update', [$invoice->id, 'search' => 'type:invoice']),
            array_merge($request, $changes, ['status' => $status])
        );

        // Not paid by a payment
        $update('paid')->assertStatus(422)->assertJsonValidationErrors(['status' => trans('documents.messages.paid_by_payments')]);
        $update('partial')->assertStatus(422)->assertJsonValidationErrors('status');

        $this->assertSame('sent', $invoice->fresh()->status);

        // Partly paid by its payments, it keeps its status, but is not made paid without one
        $invoice->update(['status' => 'partial']);

        $update('partial')->assertOk();
        $update('paid')->assertStatus(422)->assertJsonValidationErrors('status');

        $this->assertSame('partial', $invoice->fresh()->status);

        // Paid by its payments, it keeps its status on an edit of another field, like the tax number
        $invoice->update(['status' => 'paid']);

        $update('paid', ['contact_tax_number' => '1234567890'])->assertOk();
        $update('partial')->assertStatus(422)->assertJsonValidationErrors('status');

        $invoice = $invoice->fresh();

        $this->assertSame('paid', $invoice->status);
        $this->assertSame('1234567890', $invoice->contact_tax_number);
    }

    public function testItShouldLeaveThePaidStatusOfTheFormAsItWas()
    {
        $request = array_merge($this->getRequest(), ['status' => 'paid']);

        $this->loginAs()
            ->post(route('invoices.store'), $request)
            ->assertStatus(200);

        $this->assertDatabaseHas('documents', ['document_number' => $request['document_number']]);
    }

    public function testItShouldCreateInvoiceWithAttachment()
    {
        Storage::fake('uploads');
        Carbon::setTestNow(Carbon::create(2021, 05, 15));

        $file = new UploadedFile(
            base_path('public/img/empty_pages/invoices.png'),
            'invoices.png',
            'image/png',
            null,
            true
        );

        $request = $this->getRequest();
        $request['attachment'] = [$file];

        $this->loginAs()
            ->post(route('invoices.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        Storage::disk('uploads')->assertExists('2021/05/15/1/invoices/invoices.png');

        $this->assertDatabaseHas('documents', [
            'document_number' => $request['document_number']
        ]);

        $this->assertDatabaseHas('mediables', [
            'mediable_type' => Document::class,
            'tag'           => 'attachment',
        ]);

        $this->assertDatabaseHas('media', [
            'disk'           => 'uploads',
            'directory'      => '2021/05/15/1/invoices',
            'filename'       => 'invoices',
            'extension'      => 'png',
            'mime_type'      => 'image/png',
            'aggregate_type' => 'image',
        ]);
    }

    public function testItShouldDuplicateInvoice()
    {
        $invoice = $this->dispatch(new CreateDocument($this->getRequest()));

        $this->loginAs()
             ->get(route('invoices.duplicate', ['invoice' => $invoice->id]))
             ->assertStatus(302);

        $this->assertFlashLevel('success');
    }

    public function testItShouldCreateInvoiceWithRecurring()
    {
        $request = $this->getRequest(true);

        $this->loginAs()
            ->post(route('recurring-invoices.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('documents', [
            'type' => Document::INVOICE_RECURRING_TYPE,
            'document_number' => $request['document_number'],
        ]);
    }

    public function testItShouldSendInvoiceEmail()
    {
        NotificationFacade::fake();

        $invoice = $this->dispatch(new CreateDocument($this->getRequest()));

        $this->loginAs()
            ->post(route('modals.invoices.emails.store', $invoice->id), $this->getEmailRequest($invoice))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        NotificationFacade::assertSentTo($invoice->contact, Notification::class);
    }

    public function testItShouldHitRateLimitForSendInvoiceEmail()
    {
        NotificationFacade::fake();

        $limit_per_minute = (int) config('app.throttles.email.minute');

        $invoice = $this->dispatch(new CreateDocument($this->getRequest()));

        for ($i = 0; $i < $limit_per_minute; $i++) {
            $this->loginAs()
                ->post(route('modals.invoices.emails.store', $invoice->id), $this->getEmailRequest($invoice));
        }

        $this->loginAs()
            ->post(route('modals.invoices.emails.store', $invoice->id), $this->getEmailRequest($invoice))
            ->assertJson([
                'success' => false,
            ]);

        NotificationFacade::assertSentTimes(Notification::class, $limit_per_minute);
    }

    public function testItShouldSeeInvoiceUpdatePage()
    {
        $request = $this->getRequest();

        $invoice = $this->dispatch(new CreateDocument($request));

        $this->loginAs()
            ->get(route('invoices.edit', $invoice->id))
            ->assertStatus(200)
            ->assertSee($invoice->contact_email);
    }

    public function testItShouldUpdateInvoice()
    {
        $request = $this->getRequest();

        $invoice = $this->dispatch(new CreateDocument($request));

        $request['contact_email'] = $this->faker->safeEmail;

        $this->loginAs()
            ->patch(route('invoices.update', $invoice->id), $request)
            ->assertStatus(200)
            ->assertSee($request['contact_email']);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('documents', [
            'document_number' => $request['document_number'],
            'contact_email' => $request['contact_email'],
        ]);
    }

    public function testItShouldDeleteInvoice()
    {
        $request = $this->getRequest();

        $invoice = $this->dispatch(new CreateDocument($request));

        $this->loginAs()
            ->delete(route('invoices.destroy', $invoice->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted('documents', [
            'document_number' => $request['document_number'],
        ]);
    }

    public function testItShouldExportInvoices()
    {
        $count = 5;
        Document::factory()->invoice()->count($count)->create();

        Excel::fake();

        $this->loginAs()
            ->get(route('invoices.export'))
            ->assertStatus(200);

        Excel::matchByRegex();

        Excel::assertDownloaded(
            '/' . str()->filename(trans_choice('general.invoices', 2)) . '-\d{10}\.xlsx/',
            function (Export $export) use ($count) {
                // Assert that the correct export is downloaded.
                return $export->sheets()[0]->collection()->count() === $count;
            }
        );
    }

    public function testItShouldExportSelectedInvoices()
    {
        $create_count = 5;
        $select_count = 3;

        $invoices = Document::factory()->invoice()->count($create_count)->create();

        Excel::fake();

        $this->loginAs()
            ->post(
                route('bulk-actions.action', ['group' => 'sales', 'type' => 'invoices']),
                ['handle' => 'export', 'selected' => $invoices->take($select_count)->pluck('id')->toArray()]
            )
            ->assertStatus(200);

        Excel::matchByRegex();

        Excel::assertDownloaded(
            '/' . str()->filename(trans_choice('general.invoices', 2)) . '-\d{10}\.xlsx/',
            function (Export $export) use ($select_count) {
                return $export->sheets()[0]->collection()->count() === $select_count;
            }
        );
    }

    /**
     * The file the export of the recurring invoices downloads: the schedules first, then the invoices and their lines,
     * all of them of the recurring invoices only, and the file is imported back.
     */
    public function testItShouldExportRecurringInvoices()
    {
        $this->loginAs();

        // Not on the list, so in none of the sheets; made first, so the ids of the documents are not the ones of
        // their schedules
        $this->dispatch(new CreateDocument($this->getRequest()));

        $recurring = $this->dispatch(new CreateDocument($this->getRequest(true)));

        $this->assertNotEquals($recurring->id, $recurring->recurring->id);

        $response = $this->get(route('recurring-invoices.export'))->assertOk();

        $content = file_get_contents($response->baseResponse->getFile()->getPathname());

        $path = tempnam(sys_get_temp_dir(), 'export');
        file_put_contents($path, $content);
        $book = IOFactory::load($path);
        unlink($path);

        $this->assertSame([
            'recurring',
            'recurring_invoices',
            'recurring_invoice_items',
            'recurring_invoice_item_taxes',
            'recurring_invoice_histories',
            'recurring_invoice_totals',
        ], $book->getSheetNames());

        // The numbers in a sheet, one for each row
        $numbers = function ($title) use ($book) {
            $rows = $book->getSheetByName($title)->toArray();
            $column = array_search('invoice_number', array_shift($rows));

            return array_values(array_filter(array_column($rows, $column)));
        };

        $number = $recurring->document_number;

        $this->assertSame([$number], $numbers('recurring'));
        $this->assertSame([$number], $numbers('recurring_invoices'));
        $this->assertSame(array_fill(0, $recurring->items()->count(), $number), $numbers('recurring_invoice_items'));
        $this->assertSame(array_fill(0, $recurring->totals()->count(), $number), $numbers('recurring_invoice_totals'));
        $this->assertSame([$number], array_values(array_unique($numbers('recurring_invoice_histories'))));

        $items = $recurring->items()->count();
        $frequency = $recurring->recurring->frequency;

        $this->dispatch(new DeleteDocument($recurring));

        $this->post(route('recurring-invoices.import'), [
            'import' => UploadedFile::fake()->createWithContent('recurring-invoices.xlsx', $content),
        ])->assertOk();

        $this->assertFlashLevel('success');

        $imported = Document::where('type', $recurring->type)->where('document_number', $number)->first();

        $this->assertNotNull($imported);
        $this->assertSame($items, $imported->items()->count());
        $this->assertSame($frequency, $imported->recurring->frequency);
    }
    public function testItShouldImportInvoices()
    {
        Excel::fake();

        $this->loginAs()
            ->post(
                route('invoices.import'),
                [
                    'import' => UploadedFile::fake()->createWithContent(
                        'invoices.xlsx',
                        File::get(public_path('files/import/invoices.xlsx'))
                    ),
                ]
            )
            ->assertStatus(200);

        Excel::assertImported('invoices.xlsx');

        $this->assertFlashLevel('success');
    }

    public function testItShouldNotCreateRecurringWithAnInvalidFrequency()
    {
        $request = $this->getRequest(true);
        $request['recurring_frequency'] = 'invalid';

        $this->loginAs()
            ->withExceptionHandling()
            ->post(route('recurring-invoices.store'), $request)
            ->assertSessionHasErrors(['recurring_frequency']);

        $this->assertDatabaseMissing('recurring', ['frequency' => 'invalid']);
    }

    public function testItShouldNotImportRecurringWithAnInvalidFrequency()
    {
        $book = IOFactory::load(public_path('files/import/recurring-invoices.xlsx'));
        $book->getSheetByName('recurring')->setCellValue('C2', 'invalid');

        $path = tempnam(sys_get_temp_dir(), 'import');
        IOFactory::createWriter($book, 'Xlsx')->save($path);
        $content = file_get_contents($path);
        unlink($path);

        $this->loginAs()
            ->post(route('recurring-invoices.import'), [
                'import' => UploadedFile::fake()->createWithContent('recurring-invoices.xlsx', $content),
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

        $factory = $recurring ? $factory->invoice()->items()->recurring() : $factory->invoice()->items();

        return $factory->raw();
    }

    protected function api(): self
    {
        return $this->withExceptionHandling()->withHeaders([
            'Authorization' => 'Basic ' . base64_encode('test@company.com:123456'),
        ]);
    }

    public function getEmailRequest($invoice)
    {
        $notification = new Notification($invoice, 'invoice_new_customer', true);

        return [
            'document_id'   => $invoice->id,
            'to'            => [$invoice->contact->email],
            'subject'       => $notification->getSubject(),
            'body'          => $notification->getBody(),
        ];
    }
}
