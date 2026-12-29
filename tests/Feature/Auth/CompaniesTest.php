<?php

namespace Tests\Feature\Auth;

use App\Events\Common\CompanySwitched;
use App\Jobs\Auth\CreateUser;
use App\Jobs\Common\CreateContact;
use App\Models\Common\Company;
use App\Models\Common\Contact;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\Feature\FeatureTestCase;

class CompaniesTest extends FeatureTestCase
{
    public function testItShouldAskTheCompanyOnLoginWithoutADefault()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');

        $this->login($user)->assertJson(['redirect' => route('auth.companies.index')]);

        $this->visit($user, route('auth.companies.index'))
            ->assertOk()
            ->assertSee('Second Company')
            ->assertSee(route('companies.open', ['company_id' => $company->id]))
            ->assertSee(route('companies.open', ['company_id' => $this->company->id]))
            // There is no company to go back to
            ->assertDontSee('?from=', false);
    }

    public function testItShouldOpenTheDefaultCompanyOnLogin()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');

        $this->setDefault($user, $company->id)->assertJson(['success' => true]);

        $this->login($user)->assertJson(['redirect' => route('companies.open', ['company_id' => $company->id])]);

        // Also for a user coming back to the root of the app while logged in
        $this->visit($user, route('login'))->assertRedirect(route('companies.open', ['company_id' => $company->id]));
    }

    public function testItShouldNotAskAUserWithOneCompany()
    {
        $user = $this->createUser();
        $url = route('companies.open', ['company_id' => $this->company->id]);

        $this->login($user)->assertJson(['redirect' => $url]);

        $this->visit($user, route('auth.companies.index'))->assertRedirect($url);
        $this->visit($user, $url)->assertRedirect(route('dashboard', ['company_id' => $this->company->id]));
    }

    public function testItShouldNotCountTheDisabledCompanies()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Closed Company', ['enabled' => 0]);

        $this->login($user)->assertJson(['redirect' => route('companies.open', ['company_id' => $this->company->id])]);

        $this->visit($user, route('companies.open', ['company_id' => $company->id]))
            ->assertRedirect(route('auth.companies.index'));
    }

    public function testItShouldGoOnToTheLinkOpenedBeforeLogin()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');
        $url = url($company->id . '/sales/invoices');

        $this->withExceptionHandling();

        Company::forgetCurrent();

        $this->get($url)->assertRedirect(route('login'));

        $this->login($user)->assertJson(['redirect' => $url]);
    }

    public function testItShouldAskAgainWhenTheDefaultCompanyIsLost()
    {
        $user = $this->createUser();
        $lost = $this->createCompany($user, 'Lost Company');
        $this->createCompany($user, 'Third Company');

        $this->setDefault($user, $lost->id)->assertJson(['success' => true]);

        $user->companies()->detach($lost->id);

        $this->login($user)->assertJson(['redirect' => route('auth.companies.index')]);

        $this->visit($user, route('auth.companies.index'))
            ->assertOk()
            ->assertSee(trans('auth.companies.default_lost'))
            ->assertDontSee('Lost Company');

        $this->assertNull($user->fresh()->default_company_id);

        $this->visit($user, route('auth.companies.index'))->assertDontSee(trans('auth.companies.default_lost'));
    }

    public function testItShouldSwitchFromTheOpenCompany()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');

        $url = route('companies.open', ['company_id' => $company->id, 'from' => $this->company->id]);

        // The menu goes to the page
        $this->visit($user, route('dashboard', ['company_id' => $this->company->id]))
            ->assertOk()
            ->assertSee(route('auth.companies.index', ['from' => $this->company->id]))
            ->assertDontSee('dropdown-menu-company');

        $this->visit($user, route('auth.companies.index', ['from' => $this->company->id]))
            ->assertOk()
            ->assertSee($url)
            ->assertSee(trans('auth.companies.current'))
            ->assertSee(trans('general.title.manage', ['type' => trans_choice('general.companies', 2)]));

        Event::fake([CompanySwitched::class]);

        $this->visit($user, $url)->assertRedirect(route('dashboard', ['company_id' => $company->id]));

        Event::assertDispatched(CompanySwitched::class, function ($event) use ($company) {
            return $event->company->id === $company->id && $event->old_company_id === $this->company->id;
        });
    }

    public function testItShouldSwitchFromTheListOfTheCompaniesInTheSameWay()
    {
        $user = $this->createUser();
        $user->update(['landing_page' => 'invoices.index']);

        $company = $this->createCompany($user, 'Second Company');
        $foreign = $this->createCompany(null, 'Foreign Company');

        $url = route('companies.open', ['company_id' => $company->id, 'from' => $this->company->id]);

        $this->visit($user, route('companies.switch', ['company_id' => $this->company->id, 'company' => $company->id]))
            ->assertRedirect($url);

        $this->visit($user, $url)->assertRedirect(route('invoices.index', ['company_id' => $company->id]));

        $this->assertNotNull($this->getLastOpenedAt($user, $company));

        // Only the companies of the user are opened
        $response = $this->visit($user, route('companies.switch', ['company_id' => $this->company->id, 'company' => $foreign->id]));

        $this->withExceptionHandling()
            ->visit($user, $response->headers->get('Location'))
            ->assertRedirect(route('login'));
    }

    public function testItShouldShowTheLastOpenedCompanyOnTop()
    {
        $user = $this->createUser();
        $second = $this->createCompany($user, 'Second Company');
        $third = $this->createCompany($user, 'Third Company');

        // Nothing is opened yet, as for all the users after the update
        $this->visit($user, route('auth.companies.index'))
            ->assertOk()
            ->assertSee(trans('auth.companies.title'))
            ->assertDontSee('company-continue', false);

        $this->travelTo(now()->subDays(3));
        $this->visit($user, route('companies.open', ['company_id' => $third->id]))->assertRedirect();
        $this->travelBack();

        $this->travelTo(now()->subDay());
        $this->visit($user, route('companies.open', ['company_id' => $second->id]))->assertRedirect();
        $this->travelBack();

        // The last one is on top and the others are by the last opening, the ones never opened at the end
        $response = $this->visit($user, route('auth.companies.index'))
            ->assertOk()
            ->assertSee(trans('auth.companies.continue_title'))
            ->assertSee(trans('auth.companies.last_opened', ['time' => '1 day ago']))
            ->assertSee('3 days ago')
            ->assertSeeInOrder(['id="company-' . $second->id, 'id="company-' . $third->id, 'id="company-' . $this->company->id], false);

        $this->assertSame($second->id, $this->getCompanyOnTop($response));

        // It is the one before when switching from the last one
        $response = $this->visit($user, route('auth.companies.index', ['from' => $second->id]))
            ->assertOk()
            ->assertSee(trans('auth.companies.title'));

        $this->assertSame($third->id, $this->getCompanyOnTop($response));

        // The results of a search are only a list
        $this->visit($user, route('auth.companies.index', ['search' => 'Company']))
            ->assertOk()
            ->assertDontSee('company-continue', false);
    }

    public function testItShouldKeepTheLastOpenedCompanyOfEachUser()
    {
        $user = $this->createUser();
        $other = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');

        $other->companies()->attach($company->id);

        $this->visit($user, route('companies.open', ['company_id' => $company->id]))->assertRedirect();

        $this->assertNotNull($this->getLastOpenedAt($user, $company));
        $this->assertNull($this->getLastOpenedAt($user, $this->company));
        $this->assertNull($this->getLastOpenedAt($other, $company));

        // Saving the companies of the user does not lose it
        $user->companies()->sync([$this->company->id, $company->id]);

        $this->assertNotNull($this->getLastOpenedAt($user, $company));
    }

    public function testItShouldKeepTheMenuOfAUserWithOneCompany()
    {
        $this->visit($this->createUser(), route('dashboard', ['company_id' => $this->company->id]))
            ->assertOk()
            ->assertSee('dropdown-menu-company')
            ->assertDontSee('menu-company-switch');
    }

    public function testItShouldIgnoreACompanyOfAnotherUserToSwitchFrom()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');
        $foreign = $this->createCompany(null, 'Foreign Company');

        $this->visit($user, route('auth.companies.index', ['from' => $foreign->id]))
            ->assertOk()
            ->assertDontSee('Foreign Company')
            ->assertDontSee('?from=', false);

        Event::fake([CompanySwitched::class]);

        $this->visit($user, route('companies.open', ['company_id' => $company->id, 'from' => $foreign->id]))->assertRedirect();

        Event::assertNotDispatched(CompanySwitched::class);
    }

    public function testItShouldGoBackOnlyToAPageOfTheCompany()
    {
        $user = $this->createUser();
        $this->createCompany($user, 'Second Company');

        $page = route('auth.companies.index', ['from' => $this->company->id]);
        $invoices = url($this->company->id . '/sales/invoices?list_records=all');

        $this->visit($user, $page, ['Referer' => $invoices])->assertSee('href="' . $invoices . '"', false);

        $this->visit($user, $page, ['Referer' => 'https://example.test/' . $this->company->id . '/sales'])
            ->assertDontSee('example.test')
            ->assertSee('href="' . route('companies.open', ['company_id' => $this->company->id]) . '"', false);
    }

    public function testItShouldOpenTheWizardOfAnUnfinishedCompany()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Unfinished Company', ['wizard.completed' => 0]);

        $this->visit($user, route('auth.companies.index'))->assertSee(trans('auth.companies.wizard'));

        $this->visit($user, route('companies.open', ['company_id' => $company->id]))
            ->assertRedirect(route('wizard.edit', ['company_id' => $company->id]));
    }

    public function testItShouldOpenTheWizardOfTheChosenCompanyOnly()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Unfinished Company', ['wizard.completed' => 0]);
        $open_url = route('companies.open', ['company_id' => $company->id, 'from' => $this->company->id]);

        // Switching from a company with a finished wizard
        $this->visit($user, $open_url)->assertRedirect(route('wizard.edit', ['company_id' => $company->id]));

        $this->visit($user, route('wizard.edit', ['company_id' => $company->id]))
            ->assertOk()
            ->assertSee('Unfinished Company')
            ->assertSee("var url = '" . url('/' . $company->id) . "'", false)
            // The way out of the wizard
            ->assertSee(route('auth.companies.index', ['from' => $company->id]));

        $this->visit($user, route('companies.open', ['company_id' => $this->company->id]))
            ->assertRedirect(route('dashboard', ['company_id' => $this->company->id]));

        Company::forgetCurrent();

        $this->actingAs($user->fresh())
            ->patchJson(route('wizard.finish.update', ['company_id' => $company->id]))
            ->assertOk();

        $this->visit($user, $open_url)->assertRedirect(route('dashboard', ['company_id' => $company->id]));
    }

    public function testItShouldNotShowAWayOutOfTheWizardWithOneCompany()
    {
        $user = $this->createUser();

        DB::table('settings')->where('company_id', $this->company->id)->where('key', 'wizard.completed')->update(['value' => 0]);

        $this->visit($user, route('wizard.edit', ['company_id' => $this->company->id]))
            ->assertOk()
            ->assertDontSee(trans('auth.companies.switch'));
    }

    public function testItShouldTellWhoCanFinishTheWizard()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Unfinished Company', ['wizard.completed' => 0]);
        $message = trans('auth.companies.wizard_unfinished', ['company' => 'Unfinished Company']);

        $user->roles()->sync([role_model_class()::where('name', 'accountant')->value('id')]);
        $user->flushCache();

        // The wizard would answer with a 403
        $this->visit($user, route('companies.open', ['company_id' => $company->id, 'from' => $this->company->id]))
            ->assertRedirect(route('auth.companies.index', ['from' => $this->company->id]));

        $this->visit($user, route('auth.companies.index', ['from' => $this->company->id]))->assertOk()->assertSee($message);
        $this->visit($user, route('auth.companies.index'))->assertOk()->assertDontSee($message);

        $this->assertNull($this->getLastOpenedAt($user, $company));

        // With only this company the page stays open too
        $user->companies()->detach($this->company->id);

        $this->visit($user, route('auth.companies.index'))
            ->assertRedirect(route('companies.open', ['company_id' => $company->id]));

        $this->visit($user, route('companies.open', ['company_id' => $company->id]))
            ->assertRedirect(route('auth.companies.index'));

        $this->visit($user, route('auth.companies.index'))->assertOk()->assertSee($message);
    }

    public function testItShouldKeepTheMessagesOfTheLastPage()
    {
        $user = $this->createUser();
        $this->createCompany($user, 'Second Company');

        $flash = fn () => $this->withSession([])->app['session']->flash('flash_notification', collect([
            new \Laracasts\Flash\Message(['message' => 'A <b>message</b>', 'level' => 'warning']),
        ]));

        $flash();

        $this->visit($user, route('auth.companies.index'))->assertOk()->assertSee('A <b>message</b>');

        // Opening the company only redirects
        $flash();

        $this->visit($user, route('companies.open', ['company_id' => $this->company->id]))
            ->assertRedirect()
            ->assertSessionHas('flash_notification');

        $this->assertContains('flash_notification', session('_flash.old'));
        $this->assertTrue(session()->has('flash_notification'));
    }

    public function testItShouldOnlyOpenACompanyOfTheUser()
    {
        $user = $this->createUser();
        $foreign = $this->createCompany(null, 'Foreign Company');

        $this->withExceptionHandling();

        $this->visit($user, route('companies.open', ['company_id' => $foreign->id]))->assertRedirect(route('login'));

        $this->assertNotEquals($foreign->id, company_id());
    }

    public function testItShouldAskAGuestToLogin()
    {
        $this->withExceptionHandling();

        $this->get(route('auth.companies.index'))->assertRedirect(route('login'));
        $this->get(route('companies.open', ['company_id' => $this->company->id]))->assertRedirect(route('login'));
        $this->postJson(route('auth.companies.default'), ['default_company_id' => $this->company->id])->assertUnauthorized();
    }

    public function testItShouldSetAndRemoveTheDefaultCompany()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, "Tom's <b>Company</b>");

        $response = $this->setDefault($user, $company->id)
            ->assertJson([
                'success' => true,
                'message' => trans('auth.companies.default_updated', ['company' => "Tom's <b>Company</b>"]),
            ]);

        $this->assertNull($response->json('data'));
        $this->assertSame($company->id, $user->fresh()->default_company_id);

        // The name is shown as typed
        $this->visit($user, route('auth.companies.index'))
            ->assertSee('Tom&#39;s &lt;b&gt;Company&lt;/b&gt;', false)
            ->assertDontSee('<b>Company</b>', false);

        $this->setDefault($user, null)
            ->assertJson(['success' => true, 'message' => trans('auth.companies.default_removed')]);

        $this->assertNull($user->fresh()->default_company_id);
    }

    public function testItShouldNotSetACompanyTheUserCanNotOpenAsDefault()
    {
        $user = $this->createUser();
        $foreign = $this->createCompany(null, 'Foreign Company');
        $disabled = $this->createCompany($user, 'Closed Company', ['enabled' => 0]);

        foreach ([$foreign->id, $disabled->id, 999999] as $company_id) {
            $this->setDefault($user, $company_id)->assertJson(['success' => false, 'data' => null]);

            $this->assertNull($user->fresh()->default_company_id);
        }
    }

    public function testItShouldSetTheDefaultCompanyOnTheProfileOfTheUserOnly()
    {
        $user = $this->createUser();
        $other = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');
        $other->companies()->attach($company->id);

        $this->visit($user, route('profile.edit', ['company_id' => $this->company->id, 'user' => $user->id]))
            ->assertOk()
            ->assertSee('name="default_company_id"', false);

        $this->updateUser($user, 'profile.update', $user, $company->id)->assertJson(['success' => true]);

        $this->assertSame($company->id, $user->fresh()->default_company_id);

        // Removed with the empty option
        $this->updateUser($user, 'profile.update', $user, '')->assertJson(['success' => true]);

        $this->assertNull($user->fresh()->default_company_id);

        // It is not asked nor saved for another user
        $this->visit($user, route('users.edit', ['company_id' => $this->company->id, 'user' => $other->id]))
            ->assertOk()
            ->assertDontSee('name="default_company_id"', false);

        $this->updateUser($user, 'users.update', $other, $company->id)->assertJson(['success' => true]);

        $this->assertNull($other->fresh()->default_company_id);
    }

    public function testItShouldNotSaveTheProfileWithACompanyTheUserCanNotOpen()
    {
        $user = $this->createUser();
        $company = $this->createCompany($user, 'Second Company');
        $foreign = $this->createCompany(null, 'Foreign Company');
        $disabled = $this->createCompany($user, 'Closed Company', ['enabled' => 0]);

        $this->withExceptionHandling();

        $update = function ($values) use ($user) {
            Company::forgetCurrent();

            return $this->actingAs($user->fresh())->patchJson(route('profile.update', ['company_id' => $this->company->id, $user->id]), array_merge([
                'name' => 'Another Name',
                'email' => $user->email,
                'companies' => $user->companies()->pluck('companies.id')->all(),
                'roles' => (string) $this->user->roles->first()->id,
                'landing_page' => 'dashboard',
            ], $values));
        };

        foreach ([$foreign->id, $disabled->id, 'text', [$company->id]] as $company_id) {
            $update(['default_company_id' => $company_id])->assertJsonValidationErrorFor('default_company_id');
        }

        // Nor the one they leave with the same form
        $update(['default_company_id' => $company->id, 'companies' => [$this->company->id]])
            ->assertJsonValidationErrorFor('default_company_id');

        $this->assertSame($user->name, $user->fresh()->name);
        $this->assertNull($user->fresh()->default_company_id);

        $update(['default_company_id' => $company->id])->assertOk()->assertJson(['success' => true]);

        $this->assertSame('Another Name', $user->fresh()->name);
        $this->assertSame($company->id, $user->fresh()->default_company_id);
    }

    public function testItShouldAskThePortalCustomersToo()
    {
        $user = $this->createCustomer();

        $this->login($user)->assertJson(['redirect' => route('companies.open', ['company_id' => $this->company->id])]);

        $this->visit($user, route('companies.open', ['company_id' => $this->company->id]))
            ->assertRedirect(route('portal.dashboard', ['company_id' => $this->company->id]));

        $company = $this->createCompany($user, 'Second Company');
        $this->createContact($user, $company);

        $this->login($user)->assertJson(['redirect' => route('auth.companies.index')]);

        $this->visit($user, route('portal.dashboard', ['company_id' => $this->company->id]))
            ->assertOk()
            ->assertSee(route('auth.companies.index', ['from' => $this->company->id]));

        $this->visit($user, route('auth.companies.index', ['from' => $this->company->id]))
            ->assertOk()
            ->assertSee('Second Company')
            ->assertDontSee(trans('general.title.manage', ['type' => trans_choice('general.companies', 2)]));

        $this->visit($user, route('companies.open', ['company_id' => $company->id, 'from' => $this->company->id]))
            ->assertRedirect(route('portal.dashboard', ['company_id' => $company->id]));
    }

    public function testItShouldNotOpenThePortalOfACompanyTheUserIsNotACustomerOf()
    {
        $user = $this->createCustomer();
        $company = $this->createCompany($user, 'Second Company');
        $message = trans('auth.companies.no_contact', ['company' => 'Second Company']);

        $url = route('companies.open', ['company_id' => $company->id, 'from' => $this->company->id]);

        // The portal would redirect to itself
        $this->visit($user, $url)->assertRedirect(route('auth.companies.index', ['from' => $this->company->id]));

        $this->visit($user, route('auth.companies.index', ['from' => $this->company->id]))->assertOk()->assertSee($message);
        $this->visit($user, route('auth.companies.index'))->assertOk()->assertDontSee($message);

        $this->assertNull($this->getLastOpenedAt($user, $company));

        // With only this company the page stays open too, also from a link to the portal
        $user->companies()->detach($this->company->id);

        $this->visit($user, route('portal.dashboard', ['company_id' => $company->id]))
            ->assertRedirect(route('companies.open', ['company_id' => $company->id]));

        $this->visit($user, route('companies.open', ['company_id' => $company->id]))
            ->assertRedirect(route('auth.companies.index'));

        $this->visit($user, route('auth.companies.index'))->assertOk()->assertSee($message);

        $this->createContact($user, $company);

        $this->visit($user, route('companies.open', ['company_id' => $company->id]))
            ->assertRedirect(route('portal.dashboard', ['company_id' => $company->id]));

        $this->visit($user, route('portal.dashboard', ['company_id' => $company->id]))->assertOk();
    }

    public function testItShouldGoOnToThePortalLinkOpenedBeforeLogin()
    {
        $user = $this->createCustomer();
        $company = $this->createCompany($user, 'Second Company');
        $foreign = $this->createCompany(null, 'Foreign Company');

        $portal = url($company->id . '/portal/invoices');

        $this->withSession(['url.intended' => $portal]);
        $this->login($user)->assertJson(['redirect' => $portal]);

        foreach ([$foreign->id . '/portal/invoices', $company->id . '/sales/invoices', $company->id . '/portals'] as $path) {
            $this->withSession(['url.intended' => url($path)]);
            $this->login($user)->assertJson(['redirect' => route('auth.companies.index')]);
        }
    }

    public function testItShouldAskTheCompanyAfterThePasswordIsReset()
    {
        $user = $this->createUser();
        $this->createCompany($user, 'Second Company');

        $this->post(route('reset.store'), [
            'email' => $user->email,
            'token' => Password::broker()->createToken($user),
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertJson(['success' => true, 'redirect' => url('/')]);

        $this->visit($user, route('login'))->assertRedirect(route('auth.companies.index'));
    }

    public function testItShouldNotSayThatTheUserHasNoCompanyOnLogin()
    {
        $user = $this->createUser();
        $user->companies()->detach();

        $this->login($user)->assertJson(['success' => false, 'message' => trans('auth.failed')]);

        $this->assertGuest();

        // Removed from the last company while logged in
        $this->visit($user, route('login'))->assertRedirect(route('auth.companies.index'));
        $this->visit($user, route('auth.companies.index'))->assertOk()->assertSee(trans('auth.error.no_company'));
    }

    public function testItShouldLogoutWithoutACompany()
    {
        $user = $this->createUser();

        $this->visit($user, route('auth.logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function testItShouldListManyCompaniesWithTheSameQueries()
    {
        $user = $this->createUser();
        $this->createCompany($user, 'Company 2');

        [$few] = $this->getQueriesOfThePage($user);

        foreach (range(3, 25) as $number) {
            $this->createCompany($user, 'Company ' . $number);
        }

        [$many, $tables, $response] = $this->getQueriesOfThePage($user);

        $this->assertSame($few, $many);

        // All of them are listed with a search box
        $response->assertSee('Company 25')->assertSee('company-search', false);

        // The two factor code is not asked yet, so nothing of the records is on the page
        foreach (['accounts', 'contacts', 'documents', 'transactions'] as $table) {
            $this->assertStringNotContainsString($table . '"', $tables);
        }
    }

    public function testItShouldSearchAndPaginateOverTheLimit()
    {
        $user = $this->createUser();
        $companies = [];

        foreach (range(100, 204) as $number) {
            $companies[$number] = $this->createCompany($user, 'Company ' . $number, ['company.tax_number' => 'TAX' . $number]);
        }

        $this->setDefault($user, $companies[204]->id);

        // The default one is on the first page with any name
        $this->visit($user, route('auth.companies.index'))
            ->assertOk()
            ->assertSee('Company 100')
            ->assertSee('Company 204')
            ->assertDontSee('Company 203')
            ->assertSee(trans('pagination.next'));

        $this->visit($user, route('auth.companies.index', ['page' => 2]))->assertOk()->assertSee('Company 203');

        $this->visit($user, route('auth.companies.index', ['search' => 'pany 203']))
            ->assertSee('Company 203')
            ->assertDontSee('Company 204');

        // By the tax number too
        $this->visit($user, route('auth.companies.index', ['search' => 'TAX150']))->assertSee('Company 150');
        $this->visit($user, route('auth.companies.index', ['search' => 'nothing']))
            ->assertSee(trans('general.no_matching_data'))
            ->assertDontSee('Company 150');

        $this->visit($user, url('auth/companies?search[]=a&from[]=b'))->assertOk();
    }

    protected function login($user)
    {
        // Every login is on a new browser, with no company opened yet
        auth()->logout();
        Company::forgetCurrent();

        return $this->post(route('login.store'), ['email' => $user->email, 'password' => 'user-password'])->assertOk();
    }

    protected function visit($user, $url, array $headers = [])
    {
        Company::forgetCurrent();

        return $this->actingAs($user->fresh())->get($url, $headers);
    }

    protected function setDefault($user, $company_id)
    {
        Company::forgetCurrent();

        return $this->actingAs($user->fresh())
            ->postJson(route('auth.companies.default'), ['default_company_id' => $company_id])
            ->assertOk();
    }

    protected function getCompanyOnTop($response): ?int
    {
        preg_match('/id="company-last"[^>]*data-card="(\d+)"/', $response->getContent(), $matches);

        return isset($matches[1]) ? (int) $matches[1] : null;
    }

    protected function getLastOpenedAt($user, $company): ?string
    {
        return DB::table('user_companies')
            ->where('user_id', $user->id)
            ->where('company_id', $company->id)
            ->value('last_opened_at');
    }

    protected function updateUser($user, $route, $target, $default_company_id)
    {
        Company::forgetCurrent();

        return $this->actingAs($user->fresh())
            ->patchJson(route($route, ['company_id' => $this->company->id, $target->id]), [
                'name' => $target->name,
                'email' => $target->email,
                'companies' => $target->companies()->pluck('companies.id')->all(),
                'roles' => (string) $this->user->roles->first()->id,
                'landing_page' => 'dashboard',
                'default_company_id' => $default_company_id,
            ])
            ->assertOk();
    }

    protected function getQueriesOfThePage($user): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->visit($user, route('auth.companies.index'))->assertOk();

        DB::disableQueryLog();

        $queries = array_column(DB::getQueryLog(), 'query');

        return [count($queries), implode("\n", $queries), $response];
    }

    protected function createUser()
    {
        $this->company->makeCurrent();

        return $this->dispatch(new CreateUser(array_merge(user_model_class()::factory()->raw(), [
            'enabled' => 1,
            'password' => 'user-password',
            'password_confirmation' => 'user-password',
            'landing_page' => 'dashboard',
            'companies' => [$this->company->id],
            'roles' => $this->user->roles->pluck('id')->all(),
        ])));
    }

    protected function createCustomer()
    {
        Notification::fake();

        $this->company->makeCurrent();

        $contact = $this->dispatch(new CreateContact(array_merge(Contact::factory()->customer()->enabled()->raw(), [
            'create_user' => 'true',
            'locale' => 'en-GB',
            'password' => 'user-password',
            'password_confirmation' => 'user-password',
        ])));

        return $contact->fresh('user')->user;
    }

    protected function createContact($user, $company): Contact
    {
        return Contact::create([
            'company_id' => $company->id,
            'user_id' => $user->id,
            'type' => 'customer',
            'name' => $user->name,
            'email' => $user->email,
            'currency_code' => 'GBP',
            'enabled' => 1,
        ]);
    }

    /**
     * Only the company and its settings, as CreateCompany seeds all the records of a new one
     */
    protected function createCompany($user, string $name, array $values = []): Company
    {
        return Company::withoutEvents(function () use ($user, $name, $values) {
            $company = Company::create(['domain' => 'test.company', 'enabled' => $values['enabled'] ?? 1]);

            unset($values['enabled']);

            $settings = array_merge([
                'company.name' => $name,
                'company.country' => 'GB',
                'default.currency' => 'GBP',
                'wizard.completed' => 1,
            ], $values);

            foreach ($settings as $key => $value) {
                DB::table('settings')->insert(['company_id' => $company->id, 'key' => $key, 'value' => $value]);
            }

            $user?->companies()->attach($company->id);

            return $company;
        });
    }
}
