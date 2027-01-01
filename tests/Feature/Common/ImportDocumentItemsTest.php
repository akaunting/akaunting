<?php

namespace Tests\Feature\Common;

use App\Exports\Purchases\Bills\Bills as BillsExport;
use App\Exports\Purchases\RecurringBills\RecurringBills as RecurringBillsExport;
use App\Exports\Sales\Invoices\Invoices as InvoicesExport;
use App\Exports\Sales\RecurringInvoices\RecurringInvoices as RecurringInvoicesExport;
use App\Imports\Purchases\Bills\Bills as BillsImport;
use App\Imports\Purchases\RecurringBills\RecurringBills as RecurringBillsImport;
use App\Imports\Sales\Invoices\Invoices as InvoicesImport;
use App\Imports\Sales\RecurringInvoices\RecurringInvoices as RecurringInvoicesImport;
use App\Models\Document\Document;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel as ExcelType;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\Feature\FeatureTestCase;

/**
 * The discount type and the discount rate of a document item are columns that are not null. A file that leaves their
 * cells empty put null on the row, so the insert failed (Sentry C05) and the whole chunk of the file was lost.
 */
class ImportDocumentItemsTest extends FeatureTestCase
{
    protected array $files = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->loginAs();
    }

    protected function tearDown(): void
    {
        foreach ($this->files as $file) {
            @unlink($file);
        }

        parent::tearDown();
    }

    /**
     * @dataProvider documents
     */
    public function testItShouldImportTheItemsOfAFileWithoutTheirDiscount(string $type, string $export, string $import)
    {
        $document = $this->createDocument($type);

        $file = $this->exportFile(new $export());

        $this->emptyColumns($file, ['discount_type', 'discount_rate']);

        $this->deleteDocument($document);

        Excel::import(new $import(), $file);

        $items = DB::table('document_items')->where('type', $type)->get();

        $this->assertCount(1, $items);

        $this->assertSame('percent', $items->first()->discount_type);
        $this->assertEquals(0, $items->first()->discount_rate);
    }

    /**
     * @dataProvider documents
     */
    public function testItShouldKeepTheDiscountOfAnItemOfAFile(string $type, string $export, string $import)
    {
        $document = $this->createDocument($type);

        $file = $this->exportFile(new $export());

        $this->setColumns($file, ['discount_type' => 'fixed', 'discount_rate' => 7.5]);

        $this->deleteDocument($document);

        Excel::import(new $import(), $file);

        // Not the model: the discount of an item is shown by the discount location setting, the column is what is saved
        $item = DB::table('document_items')->where('type', $type)->first();

        $this->assertSame('fixed', $item->discount_type);
        $this->assertEquals(7.5, $item->discount_rate);
    }

    /**
     * The description of a line can be changed on the document, so it is not always the one of the item.
     *
     * @dataProvider documents
     */
    public function testItShouldKeepTheDescriptionOfAnItemOfADocument(string $type, string $export, string $import)
    {
        $document = $this->createDocument($type);

        DB::table('document_items')->where('document_id', $document->id)->update(['description' => 'Design work in March']);

        $file = $this->exportFile(new $export());

        // Empties the other sheets, as the payments of the document are not deleted with it
        $this->setColumns($file, []);

        $this->deleteDocument($document);

        Excel::import(new $import(), $file);

        $description = DB::table('document_items')->where('type', $type)->value('description');

        $this->assertSame('Design work in March', $description);
    }

    public static function documents(): array
    {
        return [
            'invoice' => [Document::INVOICE_TYPE, InvoicesExport::class, InvoicesImport::class],
            'bill' => [Document::BILL_TYPE, BillsExport::class, BillsImport::class],
            'recurring invoice' => [Document::INVOICE_RECURRING_TYPE, RecurringInvoicesExport::class, RecurringInvoicesImport::class],
            'recurring bill' => [Document::BILL_RECURRING_TYPE, RecurringBillsExport::class, RecurringBillsImport::class],
        ];
    }

    protected function createDocument(string $type): Document
    {
        $real_type = str_replace('-recurring', '', $type);

        $document = Document::factory()->{$real_type}()->create(['company_id' => $this->company->id]);

        if ($type !== $real_type) {
            // The recurring documents have their own type, the factory state of them builds a request, not a record
            $document->update(['type' => $type, 'document_number' => 'REC-' . $document->document_number]);

            DB::table('document_items')->where('document_id', $document->id)->update(['type' => $type]);

            $document->createRecurring(['recurring_frequency' => 'daily', 'recurring_limit_count' => 7]);
        }

        return $document;
    }

    /**
     * Leave nothing of the document in the company, so the file brings it back with its items.
     */
    protected function deleteDocument(Document $document): void
    {
        $items = DB::table('document_items')->where('document_id', $document->id)->pluck('id');

        DB::table('document_item_taxes')->whereIn('document_item_id', $items)->delete();
        DB::table('document_items')->where('document_id', $document->id)->delete();
        DB::table('document_totals')->where('document_id', $document->id)->delete();
        DB::table('document_histories')->where('document_id', $document->id)->delete();
        DB::table('recurring')->where('recurable_id', $document->id)->where('recurable_type', Document::class)->delete();
        DB::table('documents')->where('id', $document->id)->delete();

        $this->assertSame(0, DB::table('document_items')->where('document_id', $document->id)->count());
    }

    protected function exportFile($export): string
    {
        $file = tempnam(sys_get_temp_dir(), 'document-items-import') . '.xlsx';

        file_put_contents($file, Excel::raw($export, ExcelType::XLSX));

        return $this->files[] = $file;
    }

    /**
     * Empty the cells of the given columns on the items sheet, as a file does that leaves them blank.
     */
    protected function emptyColumns(string $file, array $columns): void
    {
        $this->setColumns($file, array_fill_keys($columns, null));
    }

    protected function setColumns(string $file, array $values): void
    {
        $book = IOFactory::load($file);

        // Only the document and its items matter here, so the rows of the other sheets are emptied. The sheets stay
        // with their headings: the chunk reader of the package fails on a sheet of the import the file does not have.
        foreach ($book->getAllSheets() as $other) {
            if (preg_match('/_(item_taxes|histories|totals|transactions)$/', $other->getTitle()) && ($other->getHighestRow() > 1)) {
                $other->removeRow(2, $other->getHighestRow() - 1);
            }
        }

        $sheet = null;

        foreach ($book->getAllSheets() as $candidate) {
            if (str_ends_with($candidate->getTitle(), '_items')) {
                $sheet = $candidate;
            }
        }

        $this->assertNotNull($sheet, 'The file has no items sheet');

        $headings = $sheet->toArray(null, false, false, false)[0];

        foreach ($values as $heading => $value) {
            $column = array_search($heading, $headings, true);

            $this->assertNotFalse($column, $heading . ' is not a column of the items sheet');

            for ($row = 2; $row <= $sheet->getHighestRow(); $row++) {
                $sheet->setCellValue([$column + 1, $row], $value);
            }
        }

        (new Xlsx($book))->save($file);
    }
}
