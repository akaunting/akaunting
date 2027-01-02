<?php

namespace Tests\Feature\Auth;

use App\Models\Auth\Permission;
use App\Models\Auth\Role;
use App\Traits\Permissions;
use Illuminate\Cache\Events\CacheHit;
use Illuminate\Cache\Events\CacheMissed;
use Illuminate\Support\Facades\Event;
use Tests\Feature\FeatureTestCase;

class RolePermissionsTest extends FeatureTestCase
{
    public function testItShouldAttachThePermissionsOnlyToTheRolesOfTheAdminPanel()
    {
        $admin_role = $this->createTestRole('panel', ['read-admin-panel']);
        $portal_role = $this->createTestRole('portal', ['read-client-portal']);

        $this->permissions()->attachPermissionsToAllRoles(['role-test' => 'r,u', 'read-role-test-extra']);

        $this->assertEqualsCanonicalizing(
            ['read-admin-panel', 'read-role-test', 'update-role-test', 'read-role-test-extra'],
            $admin_role->permissions()->pluck('name')->all()
        );

        $this->assertTrue($admin_role->hasPermission('read-role-test'));

        $this->assertSame(['read-client-portal'], $portal_role->permissions()->pluck('name')->all());
    }

    public function testItShouldAttachAPermissionModelAndNotTwice()
    {
        $role = $this->createTestRole('panel', ['read-admin-panel']);

        $permission = $this->permissions()->createPermission('read-role-test');

        $this->permissions()->attachPermissionsToAllRoles([$permission]);
        $this->permissions()->attachPermissionsToAllRoles([$permission]);

        $this->assertSame(1, $role->permissions()->where('name', 'read-role-test')->count());
    }

    public function testItShouldAttachTheMissingPermissionToARoleHavingOnlyTheOther()
    {
        $this->permissions()->createPermission('read-role-test');

        $role = $this->createTestRole('panel', ['read-admin-panel', 'read-role-test']);

        $this->permissions()->attachPermissionsToAllRoles(['role-test' => 'r,u']);

        $this->assertEqualsCanonicalizing(
            ['read-admin-panel', 'read-role-test', 'update-role-test'],
            $role->permissions()->pluck('name')->all()
        );
    }

    public function testItShouldNotReadThePermissionsOfTheRolesHavingThemAlready()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->createTestRole('panel-' . $i, ['read-admin-panel']);
        }

        $this->permissions()->attachPermissionsToAllRoles(['role-test' => 'r,u']);

        $new_role = $this->createTestRole('new', ['read-admin-panel']);

        $read = [];

        Event::listen([CacheHit::class, CacheMissed::class], function ($event) use (&$read) {
            if (str_starts_with($event->key, 'laratrust_permissions_for_role_')) {
                $read[] = $event->key;
            }
        });

        $this->permissions()->attachPermissionsToAllRoles(['role-test' => 'r,u']);

        $this->assertSame(['laratrust_permissions_for_role_' . $new_role->id], array_values(array_unique($read)));
        $this->assertSame(2, $new_role->permissions()->where('name', 'like', '%-role-test')->count());
    }

    public function testItShouldGetTheRolesByPermission()
    {
        $admin_role = $this->createTestRole('panel', ['read-admin-panel']);
        $portal_role = $this->createTestRole('portal', ['read-client-portal']);

        $this->assertTrue($this->permissions()->getRoles()->contains('id', $admin_role->id));
        $this->assertFalse($this->permissions()->getRoles()->contains('id', $portal_role->id));
        $this->assertTrue($this->permissions()->getRoles('read-client-portal')->contains('id', $portal_role->id));
        $this->assertSame(Role::count(), $this->permissions()->getRoles(null)->count());
    }

    /**
     * Not used by the test class itself, the trait would be loaded before the Cloud app replaces it.
     */
    protected function permissions()
    {
        return new class {
            use Permissions;
        };
    }

    protected function createTestRole($name, $permissions)
    {
        $role = Role::create([
            'name' => 'role-test-' . $name,
            'display_name' => $name,
            'description' => $name,
        ]);

        $role->attachPermissions(Permission::whereIn('name', $permissions)->get());

        return $role;
    }
}
