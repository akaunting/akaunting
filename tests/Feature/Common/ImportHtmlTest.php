<?php

namespace Tests\Feature\Common;

use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\Feature\FeatureTestCase;

/**
 * The rows of an import do not pass the firewall of the requests, so the import refuses the HTML the firewall
 * refuses in the forms itself.
 */
class ImportHtmlTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // The firewall is off in the tests, and on by default in the installs
        config(['firewall.middleware.xss.enabled' => true]);
    }

    public function testItShouldNotImportARowWithHtml()
    {
        $this->import([
            ['Plain item', 'Plain description'],
            ['Bad item', 'Description <img src=x onerror=alert(1)>'],
        ]);

        $this->assertFlashLevel('danger');

        // The file is refused as a whole, as with any other row that is not valid
        $this->assertDatabaseMissing('items', ['name' => 'Plain item']);
        $this->assertDatabaseMissing('items', ['name' => 'Bad item']);
    }

    public function testItShouldNotImportADescriptionWithAScript()
    {
        $this->import([
            ['Item with script', '<script>alert(1)</script>'],
        ]);

        $this->assertFlashLevel('danger');

        $this->assertDatabaseMissing('items', ['name' => 'Item with script']);
    }

    public function testItShouldImportTextTheFormsTake()
    {
        $this->import([
            ['Smith & Co', 'A < B and B > C'],
            ['{{ 7*7 }}', 'Braces {{ name }}'],
        ]);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('items', ['name' => 'Smith & Co', 'description' => 'A < B and B > C']);
        $this->assertDatabaseHas('items', ['name' => '{{ 7*7 }}', 'description' => 'Braces {{ name }}']);
    }

    public function testItShouldImportHtmlWhileTheFirewallLetsItIn()
    {
        config(['firewall.middleware.xss.enabled' => false]);

        $this->import([
            ['Bold item', 'Bold <b onclick=x()>description</b>'],
        ]);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('items', ['name' => 'Bold item', 'description' => 'Bold <b onclick=x()>description</b>']);
    }

    /**
     * Post an items file with the given name and description rows.
     */
    protected function import(array $rows): void
    {
        $book = new Spreadsheet();

        $sheet = $book->getActiveSheet()->setTitle('items');
        $sheet->fromArray(['name', 'type', 'description', 'sale_price', 'purchase_price', 'category_name', 'enabled'], null, 'A1');

        foreach ($rows as $i => [$name, $description]) {
            $sheet->fromArray([$name, 'product', $description, '10', '5', 'General', 'TRUE'], null, 'A' . ($i + 2));
        }

        $taxes = $book->createSheet()->setTitle('item_taxes');
        $taxes->fromArray(['item_name', 'tax_rate'], null, 'A1');

        $path = tempnam(sys_get_temp_dir(), 'items') . '.xlsx';

        IOFactory::createWriter($book, 'Xlsx')->save($path);

        $this->loginAs()
            ->post(route('items.import'), [
                'import' => UploadedFile::fake()->createWithContent('items.xlsx', file_get_contents($path)),
            ])
            ->assertOk();

        unlink($path);
    }
}
