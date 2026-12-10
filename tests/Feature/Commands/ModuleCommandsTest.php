<?php

namespace Tests\Feature\Commands;

use App\Models\Module\Module;
use Tests\Feature\FeatureTestCase;

class ModuleCommandsTest extends FeatureTestCase
{
    public function testItShouldNotEnableAModuleOfADeletedCompany()
    {
        $company_id = $this->createModuleOfDeletedCompany(false);

        $this->artisan('module:enable', ['alias' => 'test-module', 'company' => $company_id])
            ->expectsOutput("Company [{$company_id}] not found.")
            ->doesntExpectOutput('Module [test-module] enabled.')
            ->assertExitCode(0);

        $this->assertFalse((bool) Module::companyId($company_id)->alias('test-module')->value('enabled'));
    }

    public function testItShouldNotDisableAModuleOfADeletedCompany()
    {
        $company_id = $this->createModuleOfDeletedCompany(true);

        $this->artisan('module:disable', ['alias' => 'test-module', 'company' => $company_id])
            ->expectsOutput("Company [{$company_id}] not found.")
            ->doesntExpectOutput('Module [test-module] disabled.')
            ->assertExitCode(0);

        $this->assertTrue((bool) Module::companyId($company_id)->alias('test-module')->value('enabled'));
    }

    public function testItShouldNotInstallAModuleForADeletedCompany()
    {
        $company_id = $this->company->id;

        $this->company->delete();

        $this->artisan('module:install', ['alias' => 'test-module', 'company' => $company_id])
            ->expectsOutput("Company [{$company_id}] not found.")
            ->doesntExpectOutput('Module [test-module] installed!')
            ->assertExitCode(0);

        $this->assertFalse(Module::companyId($company_id)->alias('test-module')->exists());
    }

    /**
     * The module row stays behind, the company is soft deleted.
     */
    protected function createModuleOfDeletedCompany(bool $enabled): int
    {
        $company_id = $this->company->id;

        Module::create([
            'company_id' => $company_id,
            'alias' => 'test-module',
            'enabled' => $enabled ? 1 : 0,
            'created_from' => 'core::test',
            'created_by' => $this->user->id,
        ]);

        $this->company->delete();

        return $company_id;
    }
}
