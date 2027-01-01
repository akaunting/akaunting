<?php

namespace Tests\Feature\Common;

use App\Exports\Common\Sheets\Items as ItemsExport;
use App\Exports\Sales\Customers\Sheets\CustomerContactPersons as ContactPersonsExport;
use App\Exports\Sales\Customers\Sheets\Customers as CustomersExport;
use App\Imports\Common\Sheets\Items as ItemsImport;
use App\Imports\Sales\Customers\Sheets\CustomerContactPersons as ContactPersonsImport;
use App\Imports\Sales\Customers\Sheets\Customers as CustomersImport;
use App\Models\Common\Contact;
use App\Models\Common\ContactPerson;
use App\Models\Common\Item;
use Tests\Feature\FeatureTestCase;

/**
 * The export puts an apostrophe before the values that start with a formula character. The import takes it back,
 * or the phone numbers and the descriptions of an exported file come back changed.
 */
class ImportEscapedValuesTest extends FeatureTestCase
{
    public function testItShouldKeepThePhoneOfAnExportedCustomer()
    {
        $this->loginAs();

        $customer = Contact::factory()->customer()->create([
            'company_id' => $this->company->id,
            'phone' => '+44 20 7946 0958',
        ]);

        $row = $this->getExportedRow(new CustomersExport(), $customer);

        $this->assertSame("'+44 20 7946 0958", $row['phone']);
        $this->assertSame('+44 20 7946 0958', (new CustomersImport())->map($row)['phone']);
    }

    public function testItShouldSkipTheContactPersonsItAlreadyHas()
    {
        $this->loginAs();

        $customer = Contact::factory()->customer()->create(['company_id' => $this->company->id]);

        $person = ContactPerson::create([
            'company_id' => $this->company->id,
            'type' => Contact::CUSTOMER_TYPE,
            'contact_id' => $customer->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '+44 20 7946 0958',
        ]);

        $import = new ContactPersonsImport();

        $row = $import->map($this->getExportedRow(new ContactPersonsExport(), $person));

        $this->assertTrue($import->hasRow($row));
    }

    /**
     * @dataProvider descriptions
     */
    public function testItShouldKeepTheDescriptionOfAnExportedItem(string $description)
    {
        $this->loginAs();

        $item = Item::factory()->create([
            'company_id' => $this->company->id,
            'description' => $description,
        ]);

        $row = $this->getExportedRow(new ItemsExport(), $item);

        $this->assertSame($description, (new ItemsImport())->map($row)['description']);
    }

    public static function descriptions(): array
    {
        return [
            'hyphen'                => ['- 2 hours of work'],
            'plus sign'             => ['+1 year of warranty'],
            'at sign'               => ['@home'],
            'equals sign'           => ['=A1'],
            'leading space'         => [' - 2 hours of work'],
            'apostrophe of its own' => ["'t Hof"],
            'quoted'                => ["'Basic' plan"],
            'plain'                 => ['2 hours - of work'],
        ];
    }

    protected function getExportedRow($export, $model): array
    {
        return array_combine($export->fields(), $export->map($model));
    }
}
