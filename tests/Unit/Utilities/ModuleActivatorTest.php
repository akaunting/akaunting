<?php

namespace Tests\Unit\Utilities;

use App\Models\Module\Module;
use App\Utilities\ModuleActivator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\Feature\FeatureTestCase;

class ModuleActivatorTest extends FeatureTestCase
{
    protected string $path;

    protected function setUp(): void
    {
        parent::setUp();

        $this->path = storage_path('framework/testing/modules-' . uniqid());

        $this->createModule('user-app', ['user_based' => true]);
        $this->createModule('company-app');

        config(['module.scan.enabled' => true, 'module.scan.paths' => [$this->path]]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->path);

        parent::tearDown();
    }

    public function testItShouldLoadAUserBasedModuleOfAnyCompany()
    {
        // Not installed in any company
        $this->assertNotContains('user-app', $this->getUserBased());

        $this->install('company-app', $this->company->id);
        $this->install('user-app', $this->company->id + 1, false);

        $this->assertNotContains('user-app', $this->getUserBased());

        // Not the open company
        $this->install('user-app', $this->company->id + 2);

        $this->assertContains('user-app', $this->getUserBased());
        $this->assertNotContains('company-app', $this->getUserBased());
    }

    public function testItShouldNotLoadAUserBasedModuleWithoutASubscription()
    {
        $this->install('user-app', $this->company->id);

        Cache::put('apps.subscriptions', ['user-app' => (object) ['status' => false]]);

        $this->assertNotContains('user-app', $this->getUserBased());

        Cache::put('apps.subscriptions', ['user-app' => (object) ['status' => true]]);

        $this->assertContains('user-app', $this->getUserBased());
    }

    protected function getUserBased(): array
    {
        return array_keys((new ModuleActivator($this->app))->getUserBased());
    }

    protected function createModule(string $alias, array $values = []): void
    {
        File::ensureDirectoryExists($this->path . '/' . $alias);

        File::put($this->path . '/' . $alias . '/module.json', json_encode(['alias' => $alias, 'providers' => []] + $values));
    }

    protected function install(string $alias, int $company_id, bool $enabled = true): void
    {
        Module::create(['company_id' => $company_id, 'alias' => $alias, 'enabled' => $enabled]);
    }
}
