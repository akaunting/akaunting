<?php

namespace Tests\Feature\Common;

use App\Jobs\Auth\CreateUser;
use App\Jobs\Common\CreateCompany;
use App\Models\Common\Company;
use Tests\Feature\FeatureTestCase;

class ShortcutsTest extends FeatureTestCase
{
    /**
     * @dataProvider manifests
     */
    public function testItShouldOpenEveryShortcutOfTheManifest(string $manifest)
    {
        $shortcuts = json_decode(file_get_contents(base_path($manifest)), true)['shortcuts'];

        $this->assertNotEmpty($shortcuts);

        $this->loginAs();

        foreach ($shortcuts as $shortcut) {
            // The same address in the company of the user
            $page = url($this->company->id . '/' . $shortcut['url']);

            $this->get(url($shortcut['url']))->assertRedirect($page);

            $this->get($page)->assertOk();
        }
    }

    public static function manifests(): array
    {
        return [
            'shared hosting'    => ['manifest.json'],
            'laravel cloud'     => ['public/manifest.json'],
        ];
    }

    public function testItShouldOpenTheShortcutInTheLastCompanyOfTheUser()
    {
        $other = $this->createCompany();

        $this->loginAs();

        $this->get(url('sales/invoices/create'))
            ->assertRedirect(url($this->company->id . '/sales/invoices/create'));

        $this->get(url($other->id . '/common/items'))->assertOk();

        $this->get(url('sales/invoices/create'))
            ->assertRedirect(url($other->id . '/sales/invoices/create'));
    }

    public function testItShouldNotOpenTheShortcutInACompanyTheUserCanNotOpen()
    {
        $first = url($this->company->id . '/sales/invoices/create');

        $disabled = $this->createCompany();
        $disabled->enabled = 0;
        $disabled->save();

        $foreign = $this->createCompany();
        $this->user->companies()->detach($foreign->id);

        $this->loginAs();

        foreach ([$disabled->id, $foreign->id, 999999] as $company_id) {
            $this->withSession(['_previous' => ['url' => url($company_id . '/common/items')]])
                ->get(url('sales/invoices/create'))
                ->assertRedirect($first);
        }

        // Another site, and the company sent with the address
        $this->withSession(['_previous' => ['url' => 'https://another.site/' . $foreign->id . '/page']])
            ->get(url('sales/invoices/create?company_id=' . $foreign->id))
            ->assertRedirect($first);
    }

    public function testItShouldOpenTheShortcutAfterTheLogin()
    {
        $user = $this->createUser($this->user->roles->pluck('id')->all());

        $shortcut = url('banking/transactions/create?type=expense&utm_source=pwa');

        $this->withExceptionHandling();

        $this->get($shortcut)->assertRedirect(route('login'));

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'user-password'])
            ->assertJson(['success' => true, 'redirect' => $shortcut]);

        $this->get($shortcut)
            ->assertRedirect(url($this->company->id . '/banking/transactions/create?type=expense&utm_source=pwa'));
    }

    public function testItShouldOpenThePortalForACustomer()
    {
        $customer = $this->createUser([role_model_class()::where('name', 'customer')->first()->id]);

        $this->loginAs($customer)
            ->get(url('sales/invoices/create'))
            ->assertRedirect(route('portal.dashboard', ['company_id' => $this->company->id]));
    }

    /**
     * A second company of the user, who stays in the first one.
     */
    protected function createCompany(): Company
    {
        $this->loginAs();

        $company = $this->dispatch(new CreateCompany(Company::factory()->enabled()->raw([
            'enabled' => 1,
            'settings' => ['wizard.completed' => '1', 'email.protocol' => 'array'],
        ])));

        $this->company->makeCurrent();

        return $company;
    }

    protected function createUser(array $roles)
    {
        return $this->dispatch(new CreateUser(array_merge(user_model_class()::factory()->raw(), [
            'enabled' => 1,
            'password' => 'user-password',
            'password_confirmation' => 'user-password',
            'companies' => [$this->company->id],
            'roles' => $roles,
        ])));
    }
}
