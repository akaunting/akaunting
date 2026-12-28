<?php

namespace Tests\Feature\Auth;

use App\Jobs\Auth\CreateInvitation;
use App\Jobs\Auth\CreateUser;
use App\Jobs\Common\CreateContact;
use App\Models\Common\Contact;
use App\Notifications\Auth\EmailChanged;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\FeatureTestCase;

/**
 * The reset link and the codes to sign in are sent to the email, so the last address is told when it is changed
 */
class EmailChangedTest extends FeatureTestCase
{
    public function testItShouldTellTheLastAddressWhenTheEmailIsChangedOnTheProfile()
    {
        Notification::fake();

        $user = $this->createUser();
        $old_email = $user->email;
        $email = $this->getNewEmail();

        $this->loginAs($user, $this->company)
            ->patchJson(route('profile.update', $user->id), $this->getProfileData($email) + ['current_password' => 'user-password'])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame($email, $user->fresh()->email);
        $this->assertTold($old_email);
    }

    public function testItShouldTellTheLastAddressWhenTheEmailIsChangedByAnotherUser()
    {
        Notification::fake();

        $user = $this->createUser();
        $old_email = $user->email;

        $this->loginAs()
            ->patchJson(route('users.update', $user->id), $this->getProfileData($this->getNewEmail()))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTold($old_email);
    }

    public function testItShouldTellTheLastAddressWhenTheEmailIsChangedOnThePortal()
    {
        Notification::fake();

        $contact = $this->createCustomerWithUser();
        $old_email = $contact->user->email;

        $this->loginAs($contact->user, $this->company)
            ->patchJson(route('portal.profile.update', $contact->user->id), [
                'name' => $contact->name,
                'email' => $this->getNewEmail(),
                'current_password' => 'user-password',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTold($old_email);
    }

    public function testItShouldTellTheLastAddressWhenTheEmailOfTheCustomerIsChanged()
    {
        Notification::fake();

        $contact = $this->createCustomerWithUser();
        $old_email = $contact->user->email;
        $email = $this->getNewEmail();

        $this->loginAs()
            ->patchJson(route('customers.update', $contact->id), array_merge($contact->only(['type', 'name', 'currency_code']), [
                'email' => $email,
                'enabled' => 1,
            ]))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame($email, $contact->user->fresh()->email);
        $this->assertTold($old_email);
    }

    public function testItShouldNotTellWhenTheEmailStaysTheSame()
    {
        Notification::fake();

        $user = $this->createUser();

        $user->update(['name' => 'New Name', 'email' => mb_strtoupper($user->email)]);

        Notification::assertSentTimes(EmailChanged::class, 0);
    }

    public function testItShouldNotTellTheAddressOfAPendingInvitation()
    {
        Notification::fake();

        $user = $this->createUser();

        $this->loginAs();
        $this->dispatch(new CreateInvitation($user));

        $user->fresh()->update(['email' => $this->getNewEmail()]);

        Notification::assertSentTimes(EmailChanged::class, 0);
    }

    public function testItShouldChangeTheEmailAlsoWhenTheMailCannotBeSent()
    {
        $user = $this->createUser();
        $email = $this->getNewEmail();

        $this->mock(Dispatcher::class, function ($mock) {
            $mock->shouldReceive('send')->once()->andThrow(new \Exception('The mail server does not answer'));
        });

        $this->loginAs($user, $this->company)
            ->patchJson(route('profile.update', $user->id), $this->getProfileData($email) + ['current_password' => 'user-password'])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame($email, $user->fresh()->email);
    }

    public function testItShouldNotGiveTheNewAddressToTheLastOne()
    {
        $user = $this->createUser();
        $old_email = $user->email;
        $email = $this->getNewEmail();

        // The invitation is sent when the user is created
        app('mailer')->getSymfonyTransport()->flush();

        $user->update(['email' => $email, 'locale' => 'tr-TR']);

        $messages = app('mailer')->getSymfonyTransport()->messages();

        $this->assertCount(1, $messages);

        $message = $messages->first()->getOriginalMessage();

        $this->assertSame($old_email, $message->getTo()[0]->getAddress());
        $this->assertSame(trans('auth.email_changed.subject', [], 'tr-TR'), $message->getSubject());
        $this->assertStringNotContainsString($email, $message->getHtmlBody() . $message->getTextBody());
    }

    protected function assertTold(string $email)
    {
        Notification::assertSentTimes(EmailChanged::class, 1);

        Notification::assertSentTo(new AnonymousNotifiable, EmailChanged::class, function ($notification, $channels, $notifiable) use ($email) {
            return $notifiable->routes['mail'] === $email;
        });
    }

    protected function getNewEmail(): string
    {
        return user_model_class()::factory()->raw()['email'];
    }

    protected function getProfileData(string $email): array
    {
        return [
            'name' => 'New Name',
            'email' => $email,
            'companies' => [$this->company->id],
            'roles' => (string) $this->user->roles->first()->id,
            'landing_page' => 'dashboard',
        ];
    }

    protected function createCustomerWithUser()
    {
        $contact = $this->dispatch(new CreateContact(array_merge(Contact::factory()->customer()->enabled()->raw(), [
            'create_user' => 'true',
            'locale' => 'en-GB',
            'password' => 'user-password',
            'password_confirmation' => 'user-password',
        ])));

        $this->acceptInvitation($contact->fresh('user')->user);

        return $contact->fresh('user');
    }

    protected function createUser()
    {
        $user = $this->dispatch(new CreateUser(array_merge(user_model_class()::factory()->raw(), [
            'enabled' => 1,
            'password' => 'user-password',
            'password_confirmation' => 'user-password',
            'companies' => [$this->company->id],
            'roles' => $this->user->roles->pluck('id')->all(),
        ])));

        $this->acceptInvitation($user);

        return $user;
    }

    protected function acceptInvitation($user)
    {
        $user->invitation()->get()->each->delete();
    }
}
