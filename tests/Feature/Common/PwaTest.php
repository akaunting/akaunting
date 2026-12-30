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
            ->assertSee('navigator.serviceWorker.register("' . url('serviceworker.js') . '")', false);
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
        $this->assertStringContainsString('register("http://localhost/serviceworker.js")', $head);
        $this->assertStringContainsString('href="https://cdn.example.com/public/img/pwa/', $head);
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
