<?php

namespace Tests\Feature\Document;

use App\Models\Document\Document;
use Tests\Feature\FeatureTestCase;

/**
 * A document without a color uses the invoice settings color on every page it is shown,
 * while an explicit document color still wins.
 */
class DocumentColorTest extends FeatureTestCase
{
    public function testItShouldUseTheSettingColorWhenTheDocumentColorIsNull(): void
    {
        setting()->set('invoice.color', 'blue-500');
        setting()->save();

        $invoice = Document::factory()->invoice()->create([
            'company_id' => $this->company->id,
            'color' => null,
        ]);

        $this->loginAs();

        $this->get(route('invoices.show', $invoice->id))
            ->assertOk()
            ->assertSee('background-color:#006ea6 !important', false);

        $this->get(route('invoices.edit', $invoice->id))
            ->assertOk()
            ->assertSee('value="#006ea6"', false);

        $this->get(route('invoices.print', $invoice->id))
            ->assertOk()
            ->assertSee('background-color:#006ea6', false);
    }

    public function testTheDocumentColorShouldOverrideTheSettingColor(): void
    {
        setting()->set('invoice.color', 'blue-500');
        setting()->save();

        $invoice = Document::factory()->invoice()->create([
            'company_id' => $this->company->id,
            'color' => 'red-500',
        ]);

        $this->loginAs();

        $this->get(route('invoices.show', $invoice->id))
            ->assertOk()
            ->assertSee('background-color:#cc0000 !important', false);

        $this->get(route('invoices.edit', $invoice->id))
            ->assertOk()
            ->assertSee('value="#cc0000"', false);

        $this->get(route('invoices.print', $invoice->id))
            ->assertOk()
            ->assertSee('background-color:#cc0000', false);
    }
}
