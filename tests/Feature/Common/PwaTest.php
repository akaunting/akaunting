<?php

namespace Tests\Feature\Common;

use Illuminate\Routing\UrlGenerator;
use Tests\Feature\FeatureTestCase;

class PwaTest extends FeatureTestCase
{
    public function testItShouldHaveTheHeadOfTheInstalledApp()
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<link rel="manifest" href="' . url('manifest.json') . '">', false)
            ->assertSee('navigator.serviceWorker.register(', false);
    }

    public function testItShouldUseAStatusBarStyleOfApple()
    {
        preg_match('/name="apple-mobile-web-app-status-bar-style" content="([^"]*)"/', $this->getHead(), $matches);

        $this->assertContains($matches[1], ['default', 'black', 'black-translucent']);
    }

    public function testItShouldHaveAnAppleIconWithoutTransparency()
    {
        preg_match('/rel="apple-touch-icon" href="([^"]*)"/', $this->getHead(), $matches);

        $icon = imagecreatefrompng($this->getFile($matches[1]));

        $corner = imagecolorsforindex($icon, imagecolorat($icon, 0, 0));

        // iOS fills the transparent parts with black
        $this->assertSame(0, $corner['alpha']);
    }

    public function testItShouldHaveTheStartupImagesInTheSizeOfTheScreen()
    {
        preg_match_all(
            '/<link href="([^"]*)" media="\(device-width: (\d+)px\) and \(device-height: (\d+)px\) and \(-webkit-device-pixel-ratio: (\d+)\)" rel="apple-touch-startup-image"/',
            $this->getHead(),
            $images,
            PREG_SET_ORDER
        );

        $this->assertCount(substr_count($this->getHead(), 'apple-touch-startup-image'), $images);
        $this->assertNotEmpty($images);

        foreach ($images as [, $address, $width, $height, $ratio]) {
            [$image_width, $image_height] = getimagesize($this->getFile($address));

            $this->assertSame([$width * $ratio, $height * $ratio], [$image_width, $image_height], $address);
        }
    }

    public function testItShouldKeepTheManifestAndTheServiceWorkerOnTheSite()
    {
        // The browser refuses a service worker of another site
        $this->app->instance('url', new UrlGenerator($this->app['router']->getRoutes(), request(), 'https://cdn.example.com'));

        $head = $this->getHead();

        $this->assertStringContainsString('href="http://localhost/manifest.json"', $head);
        $this->assertStringStartsWith('http://localhost/serviceworker.js?', $this->getServiceWorker());
        $this->assertStringContainsString('href="https://cdn.example.com/public/img/pwa/', $head);
    }

    public function testItShouldAskForTheOfflinePageAgainWithANewVersionOrLanguage()
    {
        app()->setLocale('tr-TR');

        parse_str(parse_url($this->getServiceWorker(), PHP_URL_QUERY), $query);

        $this->assertSame(['v' => version('short'), 'lang' => 'tr-TR'], $query);
    }

    public function testItShouldShowTheOfflinePageInTheLanguageOfTheAddress()
    {
        // The service worker has no session, so it says the language itself
        $this->get('pwa/offline?lang=tr-TR')
            ->assertOk()
            ->assertSee('lang="tr-TR"', false)
            ->assertSee(trans('errors.title.offline', [], 'tr-TR'))
            ->assertSee(trans('errors.message.offline', [], 'tr-TR'));

        $this->assertStringContainsString("'pwa/offline'", file_get_contents(base_path('serviceworker.js')));
        $this->assertSame('/pwa/offline', route('pwa.offline', [], false));
    }

    public function testItShouldHaveNothingOfTheUserInTheOfflinePage()
    {
        $guest = $this->get('pwa/offline?lang=en-GB')->assertOk()->getContent();

        $user = $this->loginAs()->get('pwa/offline?lang=en-GB')
            ->assertOk()
            ->assertDontSee($this->user->name)
            ->assertDontSee($this->user->email)
            ->assertDontSee(csrf_token())
            ->getContent();

        $this->assertSame($guest, $user);
    }

    public function testItShouldShowTheOfflinePageWithoutAnotherFile()
    {
        $page = $this->get('pwa/offline')->assertOk()->getContent();

        preg_match_all('/(?:src|href|action)="([^"]*)"|url\(|@import/', $page, $addresses);

        // The logo is in the page itself
        $this->assertCount(1, $addresses[0]);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $addresses[1][0]);
    }

    public function testItShouldHaveTheTextsOfTheOfflinePageInEveryLanguage()
    {
        foreach (glob(resource_path('lang/*/errors.php')) as $file) {
            $texts = include $file;

            $this->assertNotEmpty($texts['title']['offline'] ?? null, $file);
            $this->assertNotEmpty($texts['message']['offline'] ?? null, $file);
        }
    }

    protected function getServiceWorker(): string
    {
        preg_match("/serviceWorker\.register\('([^']*)'\)/", $this->getHead(), $matches);

        return json_decode('"' . $matches[1] . '"');
    }

    protected function getHead(): string
    {
        return view('components.layouts.pwa.head')->render();
    }

    protected function getFile(string $address): string
    {
        $file = base_path(ltrim(parse_url($address, PHP_URL_PATH), '/'));

        $this->assertFileExists($file);

        return $file;
    }
}
