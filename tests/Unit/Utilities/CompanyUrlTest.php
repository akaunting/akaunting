<?php

namespace Tests\Unit\Utilities;

use App\Models\Common\Company;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\Request;
use Tests\CreatesApplication;

class CompanyUrlTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->instance(Company::class, (new Company)->forceFill(['id' => 7]));
    }

    public function testItShouldPutTheCurrentCompanyBeforeThePath(): void
    {
        $this->assertSame('http://localhost/7', company_url());
        $this->assertSame('http://localhost/7/uploads/12', company_url('uploads/12'));
        $this->assertSame('http://localhost/7/uploads/12', company_url('/uploads/12'));
        $this->assertSame('http://localhost/7/sales/invoices?search=draft', company_url('sales/invoices?search=draft'));
    }

    public function testItShouldKeepTheFolderOfTheInstallation(): void
    {
        $this->app['url']->setRequest(Request::create('https://example.com/books/7', 'GET', [], [], [], [
            'SCRIPT_NAME'       => '/books/index.php',
            'SCRIPT_FILENAME'   => '/srv/books/index.php',
        ]));

        $this->assertSame('https://example.com/books/7/uploads/12', company_url('uploads/12'));
    }

    public function testItShouldGiveTheSameAddressAsTheOnesWrittenByHand(): void
    {
        $this->assertSame(url('/' . company_id()), company_url());
        $this->assertSame(url('/' . company_id()) . '/uploads/12', company_url('uploads/12'));

        // Without a company, like in the installation
        $this->app->forgetInstance(Company::class);

        $this->assertNull(company_id());
        $this->assertSame(url('/' . company_id()), company_url());
        $this->assertSame('http://localhost/uploads/12', company_url('uploads/12'));
    }
}
