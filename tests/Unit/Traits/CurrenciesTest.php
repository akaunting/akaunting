<?php

namespace Tests\Unit\Traits;

use Akaunting\Money\Currency as MoneyCurrency;
use App\Traits\Currencies;
use Tests\TestCase;

class CurrenciesTest extends TestCase
{
    use Currencies;

    public function testItShouldGetTheCurrencyOfTheCountry()
    {
        $currencies = [
            'TR' => 'TRY',
            'US' => 'USD',
            'GB' => 'GBP',
            'DE' => 'EUR',
            'IN' => 'INR',
            'BR' => 'BRL',
            // The euro is new for them
            'BG' => 'EUR',
            'HR' => 'EUR',
        ];

        foreach ($currencies as $country => $code) {
            $this->assertSame($code, $this->getCountryCurrency($country), $country);
        }
    }

    public function testItShouldGetOnlyTheCurrenciesOfTheApp()
    {
        $this->assertNull($this->getCountryCurrency('AQ'));

        foreach (array_keys(trans('countries')) as $country) {
            $code = $this->getCountryCurrency($country);

            $this->assertTrue(is_null($code) || array_key_exists($code, MoneyCurrency::getCurrencies()), $country);
        }
    }
}
