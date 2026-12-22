<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckCmsAccess;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BackendPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_assign_and_revoke_inherited_permissions(): void
    {
        $manager = User::factory()->create();
        $user = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager);
        $roles = [];
        foreach (['news.view', 'pages.update'] as $name) {
            $role = Role::create(['name' => $name, 'guard_name' => 'web']);
            $roles[] = $role->id;
            $this->put(route('backend.permissions.roles.sync', $role), ['permissions' => [$name]])->assertSessionHasNoErrors();
        }
        $url = route('backend.permissions.users.sync', $user);
        $this->put($url, ['roles' => $roles])->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->can('news.view'));
        $this->assertTrue($user->fresh()->can('pages.update'));
        $this->get(route('backend.permissions.index'))->assertInertia(fn (Assert $page) => $page->component('Backend/Permission/Index')->has('users', 1)->has('users.0.roles', 2)->has('roles', 2)->has('roles.0.permissions', 1));
        $this->put(route('backend.permissions.roles.sync', $role), ['permissions' => []])->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->can('pages.update'));
        $this->put($url, ['roles' => []])->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->can('news.view'));
    }

    public function test_only_manager_can_assign_valid_web_roles_and_permissions(): void
    {
        $manager = User::factory()->create();
        $user = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $role = Role::create(['name' => 'Writer', 'guard_name' => 'web']);
        $other = Role::create(['name' => 'Other', 'guard_name' => 'api']);
        $url = route('backend.permissions.roles.sync', $role);
        $this->actingAs($user)->get(route('backend.permissions.index'))->assertForbidden();
        $this->put($url, ['permissions' => ['news.view']])->assertForbidden();
        $this->put(route('backend.permissions.users.sync', $user), ['roles' => [$role->id]])->assertForbidden();
        $this->actingAs($manager)->put($url, ['permissions' => ['manage-users']])->assertSessionHasErrors('permissions.0');
        $this->put(route('backend.permissions.users.sync', $manager), ['roles' => []])->assertForbidden();
        $this->put(route('backend.permissions.users.sync', $user), ['roles' => [$other->id]])->assertSessionHasErrors('roles.0');
        $this->put(route('backend.permissions.roles.sync', $other), ['permissions' => []])->assertNotFound();
    }

    public function test_routes_and_sidebar_follow_assigned_roles(): void
    {
        config(['access.user_manager_id' => null]);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Reader', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::findOrCreate('dashboard.view', 'web'));
        $user->assignRole($role);
        $this->withoutVite()->actingAs($user)->get('/dashboard')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('auth.cmsRoutes', ['dashboard'])->where('notificationFeed', null)->where('recentMessages', null));
        $this->post(route('backend.news.store'), [])->assertForbidden();
        $this->get(route('backend.users.index'))->assertForbidden()
            ->assertSeeText('You don’t have sufficient permissions')
            ->assertSeeText('Please contact your administrator to request access.');
        $user->syncRoles([]);
        $this->actingAs($user->fresh())->get('/dashboard')->assertForbidden();
        $this->get(route('no-access'))->assertOk();
    }

    public function test_delegated_user_editor_cannot_change_manager(): void
    {
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $editor = User::factory()->create();
        $role = Role::create(['name' => 'Editor', 'guard_name' => 'web']);
        foreach (['users.view', 'users.update'] as $name) {
            $role->givePermissionTo(Permission::findOrCreate($name, 'web'));
        }
        $editor->assignRole($role);
        $this->assertSame('backend.users.index', $editor->cmsLandingRoute());
        $this->withoutVite()->actingAs($editor)->get(route('backend.users.index'))->assertOk();
        $this->put(route('backend.users.update', $manager), [])->assertForbidden();
        $this->put(route('backend.users.update', User::factory()->create()), [])->assertSessionHasErrors('email');
    }

    public function test_all_cms_routes_are_mapped_and_protected(): void
    {
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $routes = $manager->cmsRoutes();
        foreach (app('router')->getRoutes() as $route) {
            if ($route->named('backend.*', 'dashboard')) {
                $this->assertContains($route->getName(), $routes);
                $this->assertContains(CheckCmsAccess::class, $route->middleware());
            }
        }
    }

    public function test_delegated_permissions_are_independent_and_bounded(): void
    {
        $manager = User::factory()->cmsManager()->create();
        $delegate = User::factory()->create();
        $target = User::factory()->create();
        $staff = Role::create(['name' => 'Staff']);
        $writer = Role::create(['name' => 'Writer']);
        $powerful = Role::create(['name' => 'Powerful']);
        $powerful->givePermissionTo(Permission::findOrCreate('users.delete', 'web'));
        $delegate->assignRole($staff);
        $edit = route('backend.permissions.roles.sync', $writer);
        $assign = route('backend.permissions.users.sync', $target);
        $payload = ['permissions' => ['news.view']];
        $roles = ['roles' => [$writer->id]];
        $this->withoutVite();
        foreach (['permissions.view', 'permissions.assign', 'permissions.assign_roles', 'news.view'] as $name) {
            Permission::findOrCreate($name, 'web');
        }
        $staff->syncPermissions(['permissions.view', 'news.view']);
        $this->actingAs($delegate->fresh())->get(route('backend.permissions.index'))->assertInertia(fn (Assert $page) => $page->where('assignRoles', false)->where('assignPermissions', false)->has('users', 0));
        $this->put($edit, $payload)->assertForbidden();
        $this->put($assign, $roles)->assertForbidden();
        $staff->givePermissionTo('permissions.assign');
        $this->actingAs($delegate->fresh())->put($edit, $payload)->assertRedirect();
        $this->assertTrue($writer->fresh()->hasPermissionTo('news.view'));
        $this->put($edit, ['permissions' => ['users.delete']])->assertForbidden();
        $this->put(route('backend.permissions.roles.sync', $staff), $payload)->assertForbidden();
        $this->put($assign, $roles)->assertForbidden();
        $staff->syncPermissions(['permissions.view', 'permissions.assign_roles', 'news.view']);
        $this->actingAs($delegate->fresh())->put($assign, $roles)->assertRedirect();
        $this->assertTrue($target->fresh()->hasRole($writer));
        $this->put($edit, $payload)->assertForbidden();
        $this->put($assign, ['roles' => [$powerful->id]])->assertForbidden();
        foreach ([$delegate, $manager] as $protected) {
            $this->put(route('backend.permissions.users.sync', $protected), $roles)->assertForbidden();
        }
    }
}
