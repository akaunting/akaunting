<?php

namespace Tests\Feature\Common;

use App\Jobs\Auth\CreateUser;
use App\Jobs\Common\CreateContact;
use App\Jobs\Document\CreateDocument;
use App\Models\Banking\Transaction;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Common\Widget;
use App\Models\Document\Document;
use App\Traits\Permissions;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\FeatureTestCase;

class AccessControlTest extends FeatureTestCase
{
    use Permissions;

    public function testItShouldNotCreateAnInlineItemInAnotherCompany()
    {
        $this->loginAs()
            ->post(route('modals.items.store'), [
                'type' => 'inline',
                'field' => 'company_id',
                'value' => '999',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $item = Item::withoutGlobalScopes()->latest('id')->first();

        $this->assertSame($this->company->id, (int) $item->company_id);
        $this->assertFalse(Item::withoutGlobalScopes()->where('company_id', 999)->exists());

        // The field the select sends is still set
        $this->loginAs()
            ->post(route('modals.items.store'), [
                'type' => 'inline',
                'field' => 'name',
                'value' => 'Inline item',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTrue(Item::where('name', 'Inline item')->exists());
    }

    public function testItShouldNotRunUpdatesWithoutTheUpdatePermission()
    {
        $user = $this->createUserWithPermissions(['read-admin-panel']);

        $this->loginAs($user)->withExceptionHandling();

        $this->get(route('updates.check'))->assertForbidden();
        $this->get(route('updates.run', ['alias' => 'core', 'version' => '1.0.0']))->assertForbidden();
        $this->post(route('updates.steps'), ['alias' => 'core', 'version' => '1.0.0'])->assertForbidden();
        $this->post(route('updates.finish'), ['alias' => 'core', 'version' => '1.0.0'])->assertForbidden();

        $this->loginAs()
            ->post(route('updates.steps'), ['name' => 'Akaunting', 'alias' => 'core', 'version' => '1.0.0'])
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function testItShouldNotChangeTheWidgetsOfAnotherUsersDashboard()
    {
        // The widget is on the dashboard of the default user
        $widget = Widget::factory()->create();
        $count = Widget::where('dashboard_id', $widget->dashboard_id)->count();

        $user = $this->createUserWithPermissions([
            'read-admin-panel', 'read-common-dashboards', 'create-common-widgets', 'read-common-widgets', 'update-common-widgets', 'delete-common-widgets',
        ]);

        $this->loginAs($user)->withExceptionHandling();

        $this->get(route('widgets.edit', $widget->id))->assertForbidden();

        $request = [
            'dashboard_id' => $widget->dashboard_id,
            'class' => $widget->class,
            'name' => 'Changed by another user',
        ];

        $this->patch(route('widgets.update', $widget->id), $request)->assertForbidden();
        $this->post(route('widgets.store'), $request)->assertForbidden();
        $this->delete(route('widgets.destroy', $widget->id))->assertForbidden();

        $fresh = Widget::withTrashed()->find($widget->id);

        $this->assertSame($widget->name, $fresh->name);
        $this->assertNull($fresh->deleted_at);
        $this->assertSame($count, Widget::where('dashboard_id', $widget->dashboard_id)->count());
    }

    public function testItShouldStillChangeTheWidgetsOfTheOwnDashboard()
    {
        $widget = Widget::factory()->create();

        $this->loginAs()
            ->patch(route('widgets.update', $widget->id), [
                'dashboard_id' => $widget->dashboard_id,
                'class' => $widget->class,
                'name' => 'Renamed',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('Renamed', $widget->fresh()->name);
    }

    public function testItShouldNotBulkExportWithoutTheReadPermission()
    {
        $customer = Contact::factory()->customer()->create();

        $user = $this->createUserWithPermissions(['read-admin-panel']);

        $this->loginAs($user)
            ->post(route('bulk-actions.action', ['group' => 'sales', 'type' => 'customers']), [
                'handle' => 'export',
                'selected' => [$customer->id],
            ])
            ->assertOk()
            ->assertJson(['success' => false, 'error' => true, 'message' => trans('errors.message.403')]);

        $this->loginAs()
            ->post(route('bulk-actions.action', ['group' => 'sales', 'type' => 'customers']), [
                'handle' => 'export',
                'selected' => [$customer->id],
            ])
            ->assertOk()
            ->assertDownload();
    }

    /**
     * A handle runs only as one of the actions of the page, with its permission, so a method the page does not list,
     * like the destroy the delete action calls, cannot be asked for to skip the permission of the delete.
     */
    public function testItShouldNotRunABulkActionThePageDoesNotList()
    {
        $transaction = Transaction::factory()->income()->create();

        $user = $this->createUserWithPermissions(['read-admin-panel', 'read-banking-transactions']);

        foreach (['destroy', 'duplicate', 'enable', 'disable', 'delete'] as $handle) {
            $this->loginAs($user)
                ->post(route('bulk-actions.action', ['group' => 'banking', 'type' => 'transactions']), [
                    'handle' => $handle,
                    'selected' => [$transaction->id],
                ])
                ->assertOk()
                ->assertJson(['success' => false, 'error' => true, 'message' => trans('errors.message.403')]);
        }

        $this->assertNotSoftDeleted($transaction);
        $this->assertSame(1, Transaction::where('type', $transaction->type)->where('amount', $transaction->amount)->count());

        // Not even for a user who may delete: the page offers the delete
        $this->loginAs()
            ->post(route('bulk-actions.action', ['group' => 'banking', 'type' => 'transactions']), [
                'handle' => 'destroy',
                'selected' => [$transaction->id],
            ])
            ->assertOk()
            ->assertJson(['success' => false, 'error' => true]);

        $this->assertNotSoftDeleted($transaction);
    }

    public function testItShouldNotResolveADocumentOfAnotherTypeOnTheRoute()
    {
        $invoice = Document::factory()->invoice()->create();
        $bill = Document::factory()->bill()->create();

        $this->loginAs()->withExceptionHandling();

        $this->get(route('invoices.show', $invoice->id))->assertOk();
        $this->get(route('invoices.show', $bill->id))->assertNotFound();
        $this->get(route('invoices.print', $bill->id))->assertNotFound();
        $this->delete(route('invoices.destroy', $bill->id))->assertNotFound();
        $this->get(route('bills.show', $invoice->id))->assertNotFound();

        $this->assertModelExists($bill);
    }

    public function testItShouldNotPreviewDocumentsWithoutTheReadPermission()
    {
        $invoice = Document::factory()->invoice()->create();

        $user = $this->createUserWithPermissions(['read-admin-panel']);

        $this->loginAs($user)
            ->withExceptionHandling()
            ->get(route('preview.invoices.show', $invoice->id))
            ->assertForbidden();
    }

    public function testItShouldNotReachAnotherTypeOverTheApi()
    {
        $invoice = Document::factory()->invoice()->create();
        $bill = Document::factory()->bill()->create();
        $vendor = Contact::factory()->vendor()->create();

        $user = $this->createUserWithPermissions([
            'read-admin-panel', 'read-api', 'read-sales-invoices', 'delete-sales-invoices', 'read-sales-customers',
        ]);

        $api = $this->withExceptionHandling()->withHeaders([
            'Authorization' => 'Basic ' . base64_encode($user->email . ':limited-password'),
        ]);

        $api->getJson(route('api.documents.show', [$invoice->id, 'search' => 'type:invoice']))->assertOk();
        $api->getJson(route('api.documents.show', [$bill->id, 'search' => 'type:invoice']))->assertStatus(500)->assertJsonMissing(['type' => 'bill']);
        $api->getJson(route('api.documents.index', ['search' => 'type:invoice or type:bill']))->assertOk()->assertJsonMissing(['type' => 'bill']);
        $api->deleteJson(route('api.documents.destroy', [$bill->id, 'search' => 'type:invoice']))->assertNotFound();
        $api->getJson(route('api.contacts.show', [$vendor->id, 'search' => 'type:customer']))->assertStatus(500)->assertJsonMissing(['email' => $vendor->email]);

        $this->assertModelExists($bill);
    }

    public function testItShouldOnlyPayTheOwnInvoicesOnThePortal()
    {
        Notification::fake();

        $owner = $this->createCustomerWithUser();
        $other = $this->createCustomerWithUser();

        $invoice = $this->dispatch(new CreateDocument(Document::factory()->invoice()->sent()->items()->raw([
            'contact_id' => $owner->id,
            'contact_name' => $owner->name,
        ])));

        $payment = ['payment_method' => 'offline-payments.cash.1'];

        // Shown to the customers, the methods the company starts with are for the admins only
        setting(['offline-payments.methods' => json_encode([[
            'code' => 'offline-payments.cash.1',
            'name' => 'Cash',
            'customer' => '1',
            'order' => '1',
            'description' => null,
        ]])])->save();

        // Another customer of the company reaches neither the payment page nor the confirm
        $this->loginAs($other->user)->withExceptionHandling();

        $this->get(route('portal.offline-payments.invoices.show', [$invoice->id] + $payment))->assertForbidden();
        $this->post(route('portal.offline-payments.invoices.confirm', $invoice->id), $payment)->assertForbidden();

        $this->assertNotEquals('paid', $invoice->fresh()->status);
        $this->assertSame(0, $invoice->transactions()->count());

        // The customer of the invoice pays it
        $this->loginAs($owner->user)
            ->post(route('portal.offline-payments.invoices.confirm', $invoice->id), $payment)
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('paid', $invoice->fresh()->status);
    }

    public function testItShouldOnlySaveTheSettingsGroupOfThePage()
    {
        $user = $this->createUserWithPermissions(['read-admin-panel', 'read-settings-localisation', 'update-settings-localisation']);

        // The localisation page asked to save the mail settings instead
        $this->loginAs($user)
            ->patch(route('settings.localisation.update'), [
                '_prefix' => 'email',
                'smtp_host' => 'mail.attacker.test',
            ])
            ->assertOk();

        $this->assertNotSame('mail.attacker.test', setting('email.smtp_host'));
    }

    public function testItShouldOnlyCreateTheReportsTheFormOffers()
    {
        $this->loginAs()
            ->get(route('reports.fields', ['class' => \App\Models\Auth\User::class]))
            ->assertOk()
            ->assertJson(['success' => false]);

        $this->loginAs()
            ->get(route('reports.fields', ['class' => \App\Reports\ProfitLoss::class]))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->loginAs()
            ->withExceptionHandling()
            ->postJson(route('reports.store'), [
                'name' => 'Report',
                'description' => 'Description',
                'class' => \App\Models\Auth\User::class,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('class');
    }

    public function testItShouldNotSuggestTheCompaniesOfOtherUsers()
    {
        $owner = $this->dispatch(new CreateUser(array_merge(user_model_class()::factory()->raw(), ['enabled' => 1])));

        // CreateCompany assigns the new company to the user creating it
        $this->actingAs($owner);

        $this->dispatch(new \App\Jobs\Common\CreateCompany(\App\Models\Common\Company::factory()->enabled()->raw([
            'name' => 'Someone Elses Company',
            'settings' => ['wizard.completed' => '1', 'email.protocol' => 'array'],
        ])));

        $this->company->makeCurrent();

        $this->loginAs()
            ->get(route('companies.autocomplete', ['query' => 'Someone Elses']))
            ->assertOk()
            ->assertDontSee('Someone Elses Company');
    }

    protected function createCustomerWithUser(): Contact
    {
        $contact = $this->dispatch(new CreateContact(array_merge(Contact::factory()->customer()->enabled()->raw(), [
            'create_user' => 'true',
            'locale' => 'en-GB',
            'password' => 'customer-password',
            'password_confirmation' => 'customer-password',
        ])));

        return $contact->fresh('user');
    }

    protected function createUserWithPermissions(array $permissions)
    {
        $role = $this->createRole('limited-' . count($permissions));

        foreach ($permissions as $permission) {
            $this->attachPermission($role, $permission);
        }

        return $this->dispatch(new CreateUser(array_merge(user_model_class()::factory()->raw(), [
            // The factory password is already a hash, which the user model hashes again
            'password' => 'limited-password',
            'enabled' => 1,
            'companies' => [$this->company->id],
            'roles' => [$role->id],
        ])));
    }
}
