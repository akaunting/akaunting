<?php

namespace Tests\Unit\Utilities;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Routing\UrlGenerator;
use InvalidArgumentException;
use Tests\CreatesApplication;

class AssetResolverTest extends TestCase
{
    use CreatesApplication;

    public function testItShouldUseThePublicFolderByDefault(): void
    {
        $this->assertSame('public', config('app.asset_prefix'));

        $this->assertSame('http://localhost/public/img/user.svg', asset_url('img/user.svg'));
    }

    /**
     * @dataProvider prefixes
     */
    public function testItShouldPutThePrefixOnceBeforeTheFilesOfTheCore(string|null $prefix, string $expected): void
    {
        config(['app.asset_prefix' => $prefix]);

        $this->assertSame($expected . 'img/user.svg', asset_url('img/user.svg'));
        $this->assertSame($expected . 'img/user.svg', asset_url('/img/user.svg'));

        // As the addresses are written today
        $this->assertSame($expected . 'img/user.svg', asset_url('public/img/user.svg'));
        $this->assertSame($expected . 'img/user.svg', asset_url('/public/img/user.svg'));
    }

    public static function prefixes(): array
    {
        return [
            'shared hosting'      => ['public', 'http://localhost/public/'],
            'laravel cloud'       => ['', 'http://localhost/'],
            'null'                => [null, 'http://localhost/'],
            'custom'              => ['static', 'http://localhost/static/'],
            'custom with slashes' => ['/static/core/', 'http://localhost/static/core/'],
        ];
    }

    public function testItShouldOnlyTakeThePublicFolderFromTheStart(): void
    {
        config(['app.asset_prefix' => '']);

        $this->assertSame('http://localhost/img/public/user.svg', asset_url('img/public/user.svg'));
        $this->assertSame('http://localhost/publicity/user.svg', asset_url('publicity/user.svg'));
    }

    public function testItShouldKeepTheVersionOfAFile(): void
    {
        $this->assertSame('http://localhost/public/css/app.css?v=3.3.4', asset_url('css/app.css?v=3.3.4'));
        $this->assertSame('http://localhost/modules/Inventory/Resources/assets/js/items.min.js?v=5.0.0', module_asset('inventory', 'js/items.min.js?v=5.0.0'));
    }

    public function testItShouldLeaveAFullAddressAsItIs(): void
    {
        $this->assertSame('https://example.com/public/logo.png', asset_url('https://example.com/public/logo.png'));
        $this->assertSame('//example.com/logo.png', asset_url('//example.com/logo.png'));
    }

    /**
     * @dataProvider prefixes
     */
    public function testItShouldNotPutThePrefixBeforeTheFilesOfAModule(string|null $prefix): void
    {
        config(['app.asset_prefix' => $prefix]);

        $expected = 'http://localhost/modules/OfflinePayments/Resources/assets/js/offline-payments.min.js';

        $this->assertSame($expected, module_asset('offline-payments', 'js/offline-payments.min.js'));
        $this->assertSame($expected, module_asset('offline-payments', '/js/offline-payments.min.js'));
        $this->assertSame($expected, module_asset('OfflinePayments', 'js/offline-payments.min.js'));
        $this->assertSame($expected, module_asset('offline-payments', 'modules/OfflinePayments/Resources/assets/js/offline-payments.min.js'));
    }

    public function testItShouldFindTheNestedFilesOfAModule(): void
    {
        $this->assertSame(
            'http://localhost/modules/CreditDebitNotes/Resources/assets/js/invoices/show.min.js',
            module_asset('credit-debit-notes', 'js/invoices/show.min.js')
        );
    }

    /**
     * @dataProvider invalidModules
     */
    public function testItShouldRefuseAnInvalidModule(string $module): void
    {
        $this->expectException(InvalidArgumentException::class);

        module_asset($module, 'js/items.min.js');
    }

    public static function invalidModules(): array
    {
        return [
            'empty'  => [''],
            'space'  => [' '],
            'folder' => ['inventory/..'],
            'parent' => ['../inventory'],
            'dot'    => ['.'],
        ];
    }

    /**
     * The entry point in the public folder gives ./ as the root of the assets, and an installation
     * may have a server of its own for them.
     *
     * @dataProvider roots
     */
    public function testItShouldFollowTheRootOfTheAssets(string $root, string $expected): void
    {
        $this->app->instance('url', new UrlGenerator($this->app['routes'], $this->app['request'], $root));

        $this->assertSame($expected . 'public/img/user.svg', asset_url('img/user.svg'));
        $this->assertSame($expected . 'modules/Inventory/Resources/assets/js/items.min.js', module_asset('inventory', 'js/items.min.js'));
    }

    public static function roots(): array
    {
        return [
            'public entry point' => ['./', './'],
            'another server'     => ['https://assets.example.com', 'https://assets.example.com/'],
        ];
    }

    /**
     * @dataProvider secureRoots
     */
    public function testItShouldGiveTheFullAddressWithHttps(string|null $root, string $expected): void
    {
        $this->app->instance('url', new UrlGenerator($this->app['routes'], $this->app['request'], $root));

        $this->assertSame($expected . 'public/img/user.svg?v=3.3.4', secure_asset_url('img/user.svg?v=3.3.4'));

        config(['app.asset_prefix' => '']);

        $this->assertSame($expected . 'img/user.svg', secure_asset_url('img/user.svg'));
        $this->assertSame($expected . 'img/user.svg', secure_asset_url('public/img/user.svg'));
    }

    public static function secureRoots(): array
    {
        return [
            'no root'               => [null, 'https://localhost/'],
            'public entry point'    => ['./', 'https://localhost/'],
            'another server'        => ['https://assets.example.com', 'https://assets.example.com/'],
            'another http server'   => ['http://assets.example.com', 'https://assets.example.com/'],
        ];
    }

    public function testItShouldGiveTheSameAddressesAsTheAssetHelperOnSharedHosting(): void
    {
        foreach (['public/img/user.svg', 'public/css/app.css?v=3.3.4', 'public/files/import/items.xlsx'] as $path) {
            $this->assertSame(asset($path), asset_url($path));
        }

        $this->assertSame(asset('modules/Inventory/Resources/assets/js/items.min.js'), module_asset('inventory', 'js/items.min.js'));
    }

    public function testItShouldNotChangeTheAssetHelper(): void
    {
        config(['app.asset_prefix' => '']);

        $this->assertSame('http://localhost/public/img/user.svg', asset('public/img/user.svg'));
        $this->assertSame('http://localhost/modules/Inventory/Resources/assets/js/items.min.js', asset('modules/Inventory/Resources/assets/js/items.min.js'));
    }

    public function testItShouldPointToARealFileInBothEnvironments(): void
    {
        foreach (['img/user.svg', 'css/app.css', 'files/import/items.xlsx'] as $path) {
            config(['app.asset_prefix' => 'public']);

            $this->assertFileExists(base_path(parse_url(asset_url($path), PHP_URL_PATH)));

            config(['app.asset_prefix' => '']);

            $this->assertFileExists(public_path(parse_url(asset_url($path), PHP_URL_PATH)));
        }
    }

    /**
     * The browser looks for these at the root of the address, so there is one for each web root.
     *
     * @dataProvider rootFiles
     */
    public function testItShouldKeepTheRootFilesTheSameInBothEnvironments(string $file): void
    {
        $shared_hosting = file_get_contents(base_path($file));
        $laravel_cloud = file_get_contents(public_path($file));

        $this->assertStringContainsString('public/img/', $shared_hosting);
        $this->assertSame(str_replace('public/img/', 'img/', $shared_hosting), $laravel_cloud);
    }

    public static function rootFiles(): array
    {
        return [
            'manifest'          => ['manifest.json'],
            'service worker'    => ['serviceworker.js'],
        ];
    }
}
