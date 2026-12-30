<?php

namespace Tests\Feature\Portal;

use App\Jobs\Common\CreateContact;
use App\Models\Common\Contact;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\FeatureTestCase;

class ProfileTest extends FeatureTestCase
{
    public function testItShouldNotUpdateFieldsTheProfileFormDoesNotHave()
    {
        $user = $this->loginAsCustomer();

        $before = $user->fresh()->only(['enabled', 'landing_page', 'created_by', 'created_from']);

        $this->patchJson(route('portal.profile.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'enabled' => 0,
            'landing_page' => 'users.index',
            'created_by' => 999,
            'created_from' => 'tampered',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertEquals($before, $user->fresh()->only(['enabled', 'landing_page', 'created_by', 'created_from']));
    }

    public function testItShouldUpdateTheLocale()
    {
        $user = $this->loginAsCustomer();

        $this->patchJson(route('portal.profile.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'locale' => 'tr-TR',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertSame('tr-TR', $user->fresh()->locale);
    }

    public function testItShouldKeepThePasswordWhenNoneIsEntered()
    {
        $user = $this->loginAsCustomer();

        $this->patchJson(route('portal.profile.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertTrue(password_verify('user-password', $user->fresh()->getAuthPassword()));
    }

    protected function loginAsCustomer()
    {
        Notification::fake();

        $contact = $this->dispatch(new CreateContact(array_merge(Contact::factory()->customer()->enabled()->raw(), [
            'create_user' => 'true',
            'locale' => 'en-GB',
            'password' => 'user-password',
            'password_confirmation' => 'user-password',
        ])));

        $user = $contact->fresh('user')->user;

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'user-password'])
            ->assertJson(['success' => true]);

        app('url')->defaults(['company_id' => $this->company->id]);

        return $user;
    }
}
