<?php

namespace Tests\Feature\Commands;

use App\Models\Module\Module;
use Tests\Feature\FeatureTestCase;

class UninstallModuleTest extends FeatureTestCase
{
    public function testItShouldFinishWithAMessageWhenTheCompanyWasDeleted()
    {
        $company_id = $this->company->id;

        Module::create([
            'company_id' => $company_id,
            'alias' => 'test-module',
            'enabled' => 1,
            'created_from' => 'core::test',
            'created_by' => $this->user->id,
        ]);

        // The module row stays behind, the company is soft deleted
        $this->company->delete();

        $this->artisan('module:uninstall', [
            'alias' => 'test-module',
            'company' => $company_id,
        ])
            ->expectsOutput("Company [{$company_id}] not found.")
            ->doesntExpectOutput('Module [test-module] uninstalled.')
            ->assertExitCode(0);

        $this->assertTrue(Module::companyId($company_id)->alias('test-module')->exists());
    }
}
