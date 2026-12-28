<?php

namespace Tests\Feature\View\Components\Contacts;

use App\View\Components\Contacts\Form\Address;
use Tests\TestCase;

class FormAddressTest extends TestCase
{
    public function test_hide_country_is_passed_to_the_component(): void
    {
        $component = new Address(type: 'customer', hideCountry: true);

        $this->assertTrue($component->hideCountry);
    }

    public function test_hide_tax_number_does_not_hide_the_state_field(): void
    {
        $component = new Address(type: 'customer', hideTaxNumber: true);

        $this->assertFalse($component->hideState);
    }
}
