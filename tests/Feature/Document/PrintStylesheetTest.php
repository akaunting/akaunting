<?php

namespace Tests\Feature\Document;

use App\Models\Document\Document;
use Tests\Feature\FeatureTestCase;

/**
 * The print layout serves the local print stylesheet inline, so Dompdf does not need
 * an HTTP request back to the application to style a PDF.
 */
class PrintStylesheetTest extends FeatureTestCase
{
    public function testItShouldInlineThePrintStylesheet(): void
    {
        $invoice = Document::factory()->invoice()->create([
            'company_id' => $this->company->id,
        ]);

        $this->loginAs()
            ->get(route('invoices.print', $invoice->id))
            ->assertOk()
            ->assertSee('.print-content {', false)
            ->assertDontSee('public/css/print.css', false);
    }
}
