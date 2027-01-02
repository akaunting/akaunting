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
    /**
     * @dataProvider assetPrefixes
     */
    public function testItShouldInlineThePrintStylesheet(string $prefix): void
    {
        config(['app.asset_prefix' => $prefix]);

        $invoice = Document::factory()->invoice()->create([
            'company_id' => $this->company->id,
        ]);

        $this->loginAs()
            ->get(route('invoices.print', $invoice->id))
            ->assertOk()
            ->assertSee('.print-content {', false)
            ->assertDontSee('css/print.css', false)
            ->assertSee(asset_url('img/favicon.ico'), false);
    }

    public static function assetPrefixes(): array
    {
        return [
            'shared hosting' => ['public'],
            'public web root' => [''],
        ];
    }
}
