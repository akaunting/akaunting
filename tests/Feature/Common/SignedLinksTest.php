<?php

namespace Tests\Feature\Common;

use App\Jobs\Document\CreateDocument;
use App\Models\Document\Document;
use Illuminate\Support\Facades\URL;
use Tests\Feature\FeatureTestCase;

class SignedLinksTest extends FeatureTestCase
{
    public function testItShouldNotExpireTheSignedLinksByDefault()
    {
        $invoice = $this->createInvoice();

        $url = signed_route('signed.invoices.show', ['company_id' => $invoice->company_id, 'invoice' => $invoice->id]);

        $this->assertStringNotContainsString('expires=', $url);

        $this->travel(365)->days();

        $this->get($url)->assertOk();
    }

    public function testItShouldExpireTheSignedLinksAfterTheDaysSet()
    {
        config(['app.signed_links.expire' => 30]);

        $invoice = $this->createInvoice();

        $url = signed_route('signed.invoices.show', ['company_id' => $invoice->company_id, 'invoice' => $invoice->id]);

        $this->assertStringContainsString('expires=', $url);

        $this->get($url)->assertOk();

        $this->travel(29)->days();

        $this->get($url)->assertOk();

        $this->travel(2)->days();

        $this->withExceptionHandling()->get($url)->assertForbidden();
    }

    public function testItShouldNotAcceptAnotherExpiry()
    {
        config(['app.signed_links.expire' => 1]);

        $invoice = $this->createInvoice();

        $url = signed_route('signed.invoices.show', ['company_id' => $invoice->company_id, 'invoice' => $invoice->id]);

        $this->withExceptionHandling()
            ->get(preg_replace('/expires=\d+/', 'expires=' . now()->addYears(10)->getTimestamp(), $url))
            ->assertForbidden();
    }

    /**
     * The mails of the queue and the daily reminders take the address of the site from APP_URL,
     * which may be written another way than the one the site is opened with.
     *
     * @dataProvider appUrls
     */
    public function testItShouldOpenTheLinksMadeWithTheAppUrl(string $app_url)
    {
        config(['app.url' => $app_url]);

        $invoice = $this->createInvoice();

        $path = $this->getPathOfLink($app_url, $invoice);

        $this->get('https://example.com' . $path)->assertOk();

        // The signature is still only for this invoice
        $another = $this->createInvoice();

        $this->withExceptionHandling()
            ->get('https://example.com' . str_replace('invoices/' . $invoice->id, 'invoices/' . $another->id, $path))
            ->assertForbidden();
    }

    public static function appUrls(): array
    {
        return [
            'the same address'  => ['https://example.com'],
            'http'              => ['http://example.com'],
            'www'               => ['https://www.example.com'],
            'another domain'    => ['https://app.example.net'],
            'slash at the end'  => ['http://example.com/'],
        ];
    }

    public function testItShouldExpireTheLinksMadeWithTheAppUrl()
    {
        config(['app.url' => 'http://example.com', 'app.signed_links.expire' => 30]);

        $path = $this->getPathOfLink('http://example.com', $this->createInvoice());

        $this->get('https://example.com' . $path)->assertOk();

        $this->travel(31)->days();

        $this->withExceptionHandling()->get('https://example.com' . $path)->assertForbidden();
    }

    public function testItShouldNotOpenTheLinksMadeWithAnUnknownAddress()
    {
        config(['app.url' => 'https://example.com']);

        $path = $this->getPathOfLink('https://unknown.com', $this->createInvoice());

        $this->withExceptionHandling()->get('https://example.com' . $path)->assertForbidden();
    }

    /**
     * The link as the queue makes it, without the address of the site.
     */
    protected function getPathOfLink(string $root, Document $invoice): string
    {
        URL::forceRootUrl($root);
        URL::forceScheme(parse_url($root, PHP_URL_SCHEME));

        $url = signed_route('signed.invoices.show', ['company_id' => $invoice->company_id, 'invoice' => $invoice->id]);

        URL::forceRootUrl(null);
        URL::forceScheme(null);

        $this->assertStringStartsWith(rtrim($root, '/') . '/', $url);

        return substr($url, strlen(rtrim($root, '/')));
    }

    protected function createInvoice()
    {
        return $this->dispatch(new CreateDocument(Document::factory()->invoice()->sent()->items()->raw()));
    }
}
