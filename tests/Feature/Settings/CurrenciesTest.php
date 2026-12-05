<?php

namespace Tests\Feature\Settings;

use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Setting\CreateCurrency;
use App\Models\Common\Contact;
use App\Models\Document\Document;
use App\Models\Setting\Currency;
use Tests\Feature\FeatureTestCase;

class CurrenciesTest extends FeatureTestCase
{
    public function testItShouldSeeCurrencyListPage()
    {
        $this->loginAs()
            ->get(route('currencies.index'))
            ->assertStatus(200)
            ->assertSeeText(trans_choice('general.currencies', 2));
    }

    public function testItShouldSeeCurrencyCreatePage()
    {
        $this->loginAs()
            ->get(route('currencies.create'))
            ->assertStatus(200)
            ->assertSeeText(trans('general.title.new', ['type' => trans_choice('general.currencies', 1)]));
    }

    public function testItShouldCreateCurrency()
    {
        $request = $this->getRequest();

        $this->loginAs()
            ->post(route('currencies.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('currencies', [
            'code' => $request['code'],
        ]);
    }

    public function testItShouldSeeCurrencyUpdatePage()
    {
        $request = $this->getRequest();

        $currency = $this->dispatch(new CreateCurrency($request));

        $this->loginAs()
            ->get(route('currencies.edit', $currency->id))
            ->assertStatus(200)
            ->assertSee($currency->code);
    }

    public function testItShouldUpdateCurrency()
    {
        $request = $this->getRequest();

        $currency = $this->dispatch(new CreateCurrency($request));

        $request['name'] = $this->faker->text(15);

        $this->loginAs()
            ->patch(route('currencies.update', $currency->id), $request)
            ->assertStatus(200)
            ->assertSee($request['name']);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('currencies', [
            'code' => $request['code'],
        ]);
    }

    public function testItShouldDeleteCurrency()
    {
        $request = $this->getRequest();

        $currency = $this->dispatch(new CreateCurrency($request));

        $this->loginAs()
            ->delete(route('currencies.destroy', $currency->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted('currencies', [
            'code' => $request['code'],
        ]);
    }

    public function testItShouldNotDeleteCurrencyUsedByVendor()
    {
        $currency = $this->createCurrencyUsedByVendor();

        $this->loginAs()
            ->delete(route('currencies.destroy', $currency->id))
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertNotSoftDeleted($currency);
    }

    public function testItShouldNotDisableCurrencyUsedByVendor()
    {
        $currency = $this->createCurrencyUsedByVendor();

        $this->loginAs()
            ->get(route('currencies.disable', $currency->id))
            ->assertStatus(200)
            ->assertJson(['success' => false]);

        $this->assertTrue($currency->fresh()->enabled);
    }

    public function testItShouldEnableCurrencyUsedByVendor()
    {
        $currency = $this->createCurrencyUsedByVendor();

        $currency->update(['enabled' => false]);

        $this->loginAs()
            ->get(route('currencies.enable', $currency->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertTrue($currency->fresh()->enabled);
    }

    public function testItShouldNotChangeCodeOfCurrencyUsedByVendor()
    {
        $currency = $this->createCurrencyUsedByVendor();

        $request = $this->getRequest();
        $request['name'] = $currency->name;

        $this->loginAs()
            ->patch(route('currencies.update', $currency->id), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertEquals($currency->code, $currency->fresh()->code);
    }

    public function testItShouldBulkUpdateCurrencyUsedByVendor()
    {
        $currency = $this->createCurrencyUsedByVendor();

        $this->loginAs()
            ->post(route('bulk-actions.action', ['group' => 'settings', 'type' => 'currencies']), [
                'handle' => 'update',
                'selected' => [$currency->id],
                'rate' => '2.5',
                'precision' => '',
                'decimal_mark' => '',
                'thousands_separator' => '',
            ])
            ->assertStatus(200);

        $fresh = $currency->fresh();

        $this->assertEquals(2.5, $fresh->rate);
        $this->assertEquals($currency->code, $fresh->code);
        $this->assertTrue($fresh->enabled);
    }

    public function createCurrencyUsedByVendor(): Currency
    {
        $currency = $this->dispatch(new CreateCurrency($this->getRequest()));

        Contact::factory()->vendor()->enabled()->create(['currency_code' => $currency->code]);

        return $currency;
    }

    public function testItShouldNotDeleteCurrencyUsedByRecurringInvoice()
    {
        $currency = $this->createCurrencyUsedByRecurringDocument(Document::INVOICE_TYPE);

        $this->loginAs()
            ->delete(route('currencies.destroy', $currency->id))
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertNotSoftDeleted($currency);
    }

    public function testItShouldNotDisableCurrencyUsedByRecurringBill()
    {
        $currency = $this->createCurrencyUsedByRecurringDocument(Document::BILL_TYPE);

        $response = $this->loginAs()
            ->get(route('currencies.disable', $currency->id))
            ->assertStatus(200)
            ->assertJson(['success' => false]);

        $this->assertStringContainsString('recurring bill', $response->json('message'));

        $this->assertTrue($currency->fresh()->enabled);
    }

    public function testItShouldNotChangeCodeOfCurrencyUsedByRecurringInvoice()
    {
        $currency = $this->createCurrencyUsedByRecurringDocument(Document::INVOICE_TYPE);

        $request = $this->getRequest();
        $request['name'] = $currency->name;

        $this->loginAs()
            ->patch(route('currencies.update', $currency->id), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertEquals($currency->code, $currency->fresh()->code);
    }

    public function testItShouldDeleteCurrencyOfDeletedRecurringInvoice()
    {
        $currency = $this->createCurrencyUsedByRecurringDocument(Document::INVOICE_TYPE);

        $this->dispatch(new DeleteDocument($currency->invoice_recurring()->first()));

        $this->loginAs()
            ->delete(route('currencies.destroy', $currency->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted($currency);
    }

    public function createCurrencyUsedByRecurringDocument(string $type): Currency
    {
        $currency = $this->dispatch(new CreateCurrency($this->getRequest()));

        $request = Document::factory()->$type()->items()->recurring()->raw();
        $request['currency_code'] = $currency->code;
        $request['currency_rate'] = $currency->rate;
        $request['items'][0]['currency'] = $currency->code;

        $this->dispatch(new CreateDocument($request));

        return $currency;
    }

    public function getRequest()
    {
        return Currency::factory()->enabled()->raw();
    }
}
