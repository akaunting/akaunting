<?php

namespace Tests\Feature\Wizard;

use App\Jobs\Banking\CreateTransaction;
use App\Jobs\Document\CreateDocument;
use App\Models\Banking\Account;
use App\Models\Banking\Transaction;
use App\Models\Common\Media;
use App\Models\Document\Document;
use App\Models\Setting\Currency;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\Feature\FeatureTestCase;
use Image;

class CompaniesTest extends FeatureTestCase
{
    public function testItShouldSeeCompanyUpdatePage()
    {
        $this->loginAs()
            ->get(route('wizard.companies.edit'))
            ->assertStatus(200)
            ->assertSeeText(trans('general.wizard'));
    }

    public function testItShouldUpdateCompany()
    {
        $request = $this->getRequest();

        $message = trans('messages.success.updated', ['type' => trans_choice('general.companies', 2)]);

        $this->loginAs()
            ->post(route('wizard.companies.update'), $request)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => $message,
            ]);
    }

    public function testItShouldStoreCroppedCompanyLogo()
    {
        $request = $this->getRequest();
        $request['logo'] = UploadedFile::fake()->image('akaunting-logo.jpg', 1000, 1000);

        $this->loginAs()
            ->post(route('wizard.companies.update'), $request)
            ->assertOk();

        $media = Media::find(setting('company.logo'));
        $this->assertNotNull($media);

        $image = Image::make($media->contents());

        $this->assertLessThanOrEqual(config('filesystems.max_width'), $image->width());
        $this->assertLessThanOrEqual(config('filesystems.max_height'), $image->height());
        $this->assertSame($image->width(), $image->height());
    }

    public function testItShouldRejectOversizedCompanyLogo()
    {
        $request = $this->getRequest();
        $request['logo'] = UploadedFile::fake()->image('akaunting-logo.jpg', 2000, 1000);

        $this->expectException(ValidationException::class);

        $this->loginAs()
            ->post(route('wizard.companies.update'), $request);
    }

    public function testItShouldUseTheCurrencyOfTheCountry()
    {
        $this->saveCountry('TR')->assertJsonPath('data.code', 'TRY')->assertJsonPath('data.default', true);

        $currency = Currency::where('code', 'TRY')->first();

        $this->assertSame('TRY', default_currency());
        $this->assertEquals(1, $currency->rate);
        $this->assertTrue($currency->enabled);
        $this->assertSame('TRY', Account::find(setting('default.account'))->currency_code);
        $this->assertDatabaseHas('currencies', ['company_id' => $this->company->id, 'code' => 'USD', 'deleted_at' => null]);
    }

    public function testItShouldUseTheExistingCurrencyOfTheCountry()
    {
        Currency::factory()->create(['code' => 'TRY', 'rate' => 0.05, 'enabled' => 0]);

        $this->saveCountry('TR')->assertJsonPath('data.code', 'TRY');

        $currencies = Currency::where('code', 'TRY')->get();

        $this->assertCount(1, $currencies);
        $this->assertEquals(1, $currencies->first()->rate);
        $this->assertTrue($currencies->first()->enabled);
        $this->assertSame('TRY', default_currency());
    }

    public function testItShouldKeepTheCurrencyIfTheCountryHasNoOther()
    {
        // The second one has no currency at all
        foreach (['US', 'AQ'] as $country) {
            $this->saveCountry($country)->assertJsonPath('data', null);

            $this->assertSame('USD', default_currency());
        }
    }

    public function testItShouldKeepTheCurrencyTheUserHasPicked()
    {
        setting()->set('default.currency', 'EUR');

        $this->saveCountry('TR')->assertJsonPath('data', null);

        $this->assertSame('EUR', default_currency());
    }

    public function testItShouldKeepTheCurrencyOfACompanyWithTransactions()
    {
        $this->dispatch(new CreateTransaction(Transaction::factory()->income()->raw()));

        $this->saveCountry('TR')->assertJsonPath('data', null);

        $this->assertSame('TR', setting('company.country'));
        $this->assertSame('USD', default_currency());
        $this->assertDatabaseMissing('currencies', ['company_id' => $this->company->id, 'code' => 'TRY']);
    }

    public function testItShouldKeepTheCurrencyOfACompanyWithDocuments()
    {
        $this->dispatch(new CreateDocument(Document::factory()->invoice()->items()->raw()));

        $this->saveCountry('TR')->assertJsonPath('data', null);

        $this->assertSame('USD', default_currency());
    }

    public function testItShouldNotUseTheCurrencyOfACountryThatCannotBeSaved()
    {
        $this->saveCountry('TR', 'US')->assertJsonPath('data', null);

        $this->assertSame('US', setting('company.country'));
        $this->assertSame('USD', default_currency());
    }

    protected function saveCountry(string $country, ?string $saved_country = null)
    {
        $this->loginAs();

        setting()->set('company.country', $saved_country);
        setting()->save();

        return $this->post(route('wizard.companies.update'), ['country' => $country] + $this->getRequest())
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function getRequest()
    {
        return [
            'financial_start' => '01-04',
            'address' => $this->faker->address,
            'tax_number' => $this->faker->randomNumber(9),
            'country' => $this->faker->randomElement(array_keys(trans('countries'))),
            //'logo' => UploadedFile::fake()->image('akaunting-logo.jpg'),
        ];
    }
}
