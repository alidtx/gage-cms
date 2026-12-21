<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->cmsManager()->create();

        $response = $this
            ->actingAs($user)
            ->get('/backend/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->cmsManager()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/backend/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/backend/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->cmsManager()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/backend/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/backend/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    private function userWithDeletionPermission(): User
    {
        $role = Role::create(['name' => 'Member', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::findOrCreate('profile.view', 'web'));
        $role->givePermissionTo(Permission::findOrCreate('profile.delete', 'web'));

        return User::factory()->create()->assignRole($role);
    }

    public function test_primary_administrator_cannot_delete_their_account_even_with_permission(): void
    {
        $user = $this->userWithDeletionPermission();
        config(['access.user_manager_id' => $user->id]);
        $this->actingAs($user)->delete(route('backend.profile.destroy'), ['password' => 'password'])
            ->assertForbidden()->assertSeeText('The primary administrator cannot delete their own account.');
        $this->assertAuthenticatedAs($user);
        $this->assertModelExists($user);
    }

    public function test_profile_view_permission_alone_does_not_allow_deletion(): void
    {
        $user = $this->userWithDeletionPermission();
        $user->roles()->firstOrFail()->revokePermissionTo('profile.delete');
        $this->actingAs($user->fresh())->delete(route('backend.profile.destroy'), ['password' => 'password'])
            ->assertForbidden();
        $this->assertAuthenticatedAs($user);
        $this->assertModelExists($user);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = $this->userWithDeletionPermission();

        $response = $this
            ->actingAs($user)
            ->delete('/backend/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = $this->userWithDeletionPermission();

        $response = $this
            ->actingAs($user)
            ->from('/backend/profile')
            ->delete('/backend/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrors('password')
            ->assertRedirect('/backend/profile');

        $this->assertNotNull($user->fresh());
    }
}
