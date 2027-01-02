<?php

namespace Tests\Feature\Common;

use App\Jobs\Common\CreateCompany;
use App\Models\Common\Company;
use App\Models\Document\Document;
use Illuminate\Testing\TestResponse;
use Livewire\Mechanisms\HandleRequests\HandleRequests;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\Feature\FeatureTestCase;

/**
 * Sends the updates like the browser does: it posts the snapshots of a page to the address the page gave it.
 */
class LivewireUpdatesTest extends FeatureTestCase
{
    public function testItShouldUpdateTheComponentsOfAPage()
    {
        Document::factory()->invoice()->create();

        $page = $this->loginAs()->get(route('invoices.index'))->assertOk();

        $uri = $this->getUpdateUri($page);

        $this->assertSame(url($this->company->id . '/livewire/update'), $uri);

        // All the components of the page in one request, like the browser bundles them
        $this->postUpdate($uri, $this->getSnapshots($page))
            ->assertOk()
            ->assertJsonStructure(['components' => [['snapshot', 'effects']]]);

        // An action of a component, which changes the setting of the user
        $key = 'favorites.tab.' . $this->user->id;

        $this->postUpdate($uri, [$this->getSnapshot($page, 'tab.pin')], [['path' => '', 'method' => 'changeStatus', 'params' => ['all']]])
            ->assertOk();

        $this->assertSame(['invoice' => 'all'], json_decode(setting($key), true));
    }

    public function testItShouldUpdateTheComponentsWhenInstalledInASubFolder()
    {
        $server = [
            'SCRIPT_FILENAME' => public_path('index.php'),
            'SCRIPT_NAME' => '/akaunting/index.php',
            'PHP_SELF' => '/akaunting/index.php',
        ];

        $page = $this->loginAs()
            ->withServerVariables($server)
            ->get('http://localhost/akaunting/' . $this->company->id . '/sales/invoices')
            ->assertOk();

        $uri = $this->getUpdateUri($page);

        // The browser has to reach the folder Akaunting is installed in
        $this->assertSame('http://localhost/akaunting/' . $this->company->id . '/livewire/update', $uri);

        $this->withServerVariables($server)
            ->postUpdate($uri, $this->getSnapshots($page))
            ->assertOk();
    }

    public function testItShouldUpdateTheComponentsWhenTheRoutesAreCached()
    {
        $router = $this->app['router'];

        $router->setCompiledRoutes($router->getRoutes()->compile());

        // routes/common.php is not read with cached routes, so Livewire keeps its own route, which has no company
        app(HandleRequests::class)->setUpdateRoute(fn () => $router->getRoutes()->getByName('default.livewire.update'));

        $page = $this->loginAs()->get(route('invoices.index'))->assertOk();

        $uri = $this->getUpdateUri($page);

        $this->assertSame(url($this->company->id . '/livewire/update'), $uri);

        $this->postUpdate($uri, $this->getSnapshots($page))
            ->assertOk();
    }

    public function testItShouldNotUpdateTheComponentsOfAPageOfAnotherCompany()
    {
        $page = $this->loginAs()->get(route('invoices.index'))->assertOk();

        $snapshots = $this->getSnapshots($page);

        // A company the user is also in, so the update route lets the request in
        $company = $this->dispatch(new CreateCompany(Company::factory()->enabled()->raw([
            'settings' => ['wizard.completed' => '1', 'email.protocol' => 'array'],
        ])));

        $this->company->makeCurrent();

        $this->assertTrue($this->user->companies()->where('id', $company->id)->exists());

        // The update route of the other company refuses them (FeatureTestCase leaves the exceptions unhandled)
        try {
            $this->postUpdate(url($company->id . '/livewire/update'), $snapshots);

            $this->fail('The snapshots of a page of the company were updated on another company');
        } catch (NotFoundHttpException) {
            //
        }

        // The same snapshots still update on their own company
        $this->postUpdate($this->getUpdateUri($page), $snapshots)
            ->assertOk();
    }

    protected function postUpdate(string $uri, array $snapshots, array $calls = []): TestResponse
    {
        $components = array_map(fn ($snapshot) => [
            'snapshot' => $snapshot,
            'updates' => [],
            'calls' => $calls,
        ], $snapshots);

        return $this->withHeaders(['X-Livewire' => 'true'])
            ->postJson($uri, ['components' => $components]);
    }

    protected function getUpdateUri(TestResponse $page): string
    {
        $this->assertSame(1, preg_match('/data-update-uri="([^"]+)"/', $page->getContent(), $match));

        return html_entity_decode($match[1], ENT_QUOTES);
    }

    protected function getSnapshots(TestResponse $page): array
    {
        preg_match_all('/wire:snapshot="([^"]+)"/', $page->getContent(), $matches);

        $this->assertNotEmpty($matches[1]);

        return array_map(fn ($snapshot) => html_entity_decode($snapshot, ENT_QUOTES), $matches[1]);
    }

    protected function getSnapshot(TestResponse $page, string $name): string
    {
        foreach ($this->getSnapshots($page) as $snapshot) {
            if (json_decode($snapshot, true)['memo']['name'] === $name) {
                return $snapshot;
            }
        }

        $this->fail('The page has no ' . $name . ' component');
    }
}
