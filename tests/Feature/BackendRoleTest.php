<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BackendRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_list_rename_and_delete_roles(): void
    {
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager)->post(route('backend.roles.store'), [
            'name' => 'Editor', 'guard_name' => 'api', 'permissions' => ['manage-users'],
        ])->assertSessionHasNoErrors()->assertRedirect(route('backend.roles.index'));
        $role = Role::where('name', 'Editor')->firstOrFail();
        $this->assertSame('web', $role->guard_name);
        $this->assertSame(0, $role->permissions()->count());
        $this->get(route('backend.roles.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Backend/Role/Index')->has('roles.data', 1)
            ->where('roles.data.0.name', 'Editor')->where('roles.data.0.users_count', 0));

        $this->put(route('backend.roles.update', $role), ['name' => 'Editor'])->assertSessionHasNoErrors();
        $this->put(route('backend.roles.update', $role), ['name' => 'Content Editor'])->assertSessionHasNoErrors();
        $this->assertSame('Content Editor', $role->fresh()->name);
        $this->delete(route('backend.roles.destroy', $role))->assertRedirect(route('backend.roles.index'));
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_role_validation_rejects_empty_duplicate_and_long_names(): void
    {
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $existing = Role::create(['name' => 'Editor', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Reviewer', 'guard_name' => 'web']);
        $this->actingAs($manager);
        foreach (['', str_repeat('a', 256), 'Editor'] as $name) {
            $this->post(route('backend.roles.store'), ['name' => $name])->assertSessionHasErrors('name');
        }
        $this->put(route('backend.roles.update', $role), ['name' => $existing->name])->assertSessionHasErrors('name');
        $this->assertSame('Reviewer', $role->fresh()->name);
        $this->assertDatabaseCount('roles', 2);
    }

    public function test_only_manager_can_access_role_actions(): void
    {
        $role = Role::create(['name' => 'Editor', 'guard_name' => 'web']);
        $this->get(route('backend.roles.index'))->assertRedirect(route('login'));
        $this->post(route('backend.roles.store'), [])->assertRedirect(route('login'));
        $this->put(route('backend.roles.update', $role), [])->assertRedirect(route('login'));
        $this->delete(route('backend.roles.destroy', $role))->assertRedirect(route('login'));
        $manager = User::factory()->create();
        $other = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($other)->get(route('backend.roles.index'))->assertForbidden();
        $this->post(route('backend.roles.store'), ['name' => 'Admin'])->assertForbidden();
        $this->put(route('backend.roles.update', $role), ['name' => 'Changed'])->assertForbidden();
        $this->delete(route('backend.roles.destroy', $role))->assertForbidden();
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'Editor']);
    }

    public function test_assigned_roles_cannot_be_deleted_and_other_guards_are_not_managed(): void
    {
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $role = Role::create(['name' => 'Editor', 'guard_name' => 'web']);
        $role->users()->attach($manager->id);
        $other = Role::create(['name' => 'API role', 'guard_name' => 'api']);
        $this->actingAs($manager)->delete(route('backend.roles.destroy', $role))->assertSessionHasErrors('role');
        $this->assertDatabaseHas('roles', ['id' => $role->id]);
        $this->get(route('backend.roles.index'))->assertInertia(fn (Assert $page) => $page
            ->has('roles.data', 1)->where('roles.data.0.users_count', 1));
        $this->put(route('backend.roles.update', $other), ['name' => 'Changed'])->assertNotFound();
        $this->delete(route('backend.roles.destroy', $other))->assertNotFound();
    }
}
