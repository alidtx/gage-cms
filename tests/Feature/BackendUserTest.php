<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BackendUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_list_and_create_users_without_changing_their_session(): void
    {
        Notification::fake();
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager)->get(route('backend.users.index'))
            ->assertInertia(fn (Assert $page) => $page->component('Backend/User/Index')
                ->has('users.data', 1)->missing('users.data.0.password')->missing('users.data.0.remember_token'));

        $this->post(route('backend.users.store'), [
            'name' => 'New Colleague', 'email' => ' COLLEAGUE@example.com ',
            'password' => 'Abcdefg!', 'password_confirmation' => 'Abcdefg!',
            'email_verified_at' => now(), 'id' => 999, 'roles' => ['admin'],
        ])->assertSessionHasNoErrors()->assertRedirect(route('backend.users.index'));

        $user = User::where('email', 'colleague@example.com')->firstOrFail();
        $this->assertSame('New Colleague', $user->name);
        $this->assertTrue(Hash::check('Abcdefg!', $user->password));
        $this->assertNull($user->email_verified_at);
        $this->assertNotSame(999, $user->id);
        $this->assertAuthenticatedAs($manager);
        Notification::assertNothingSent();
    }

    public function test_guests_and_non_managers_cannot_access_user_management(): void
    {
        $this->get(route('backend.users.index'))->assertRedirect(route('login'));
        $this->post(route('backend.users.store'), [])->assertRedirect(route('login'));
        $manager = User::factory()->create();
        $other = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($other)->get(route('backend.users.index'))->assertForbidden();
        $this->post(route('backend.users.store'), [])->assertForbidden();
        $this->assertDatabaseCount('users', 2);
        config(['access.user_manager_id' => null]);
        $this->actingAs($manager)->get(route('backend.users.index'))->assertForbidden();
    }

    public function test_invalid_account_details_do_not_create_users(): void
    {
        $manager = User::factory()->create(['email' => 'admin@example.com']);
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager)->post(route('backend.users.store'), [
            'name' => '', 'email' => 'ADMIN@example.com', 'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post(route('backend.users.store'), [
            'name' => 'Colleague', 'email' => 'not-an-email',
            'password' => 'Abcdefg!', 'password_confirmation' => 'Mismatch123!',
        ])->assertSessionHasErrors(['email', 'password']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_passwords_require_eight_characters_both_cases_and_a_symbol(): void
    {
        $manager = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager);

        foreach (['Abcdef!', 'abcdefg!', 'ABCDEFG!', 'Abcdefgh'] as $password) {
            $this->post(route('backend.users.store'), [
                'name' => 'Colleague', 'email' => 'colleague@example.com',
                'password' => $password, 'password_confirmation' => $password,
            ])->assertSessionHasErrors('password');
        }

        $this->assertDatabaseCount('users', 1);
    }

    public function test_manager_can_edit_user_with_optional_password_and_delete_user(): void
    {
        $manager = User::factory()->create();
        $user = User::factory()->create();
        $originalPassword = $user->password;
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager)->put(route('backend.users.update', $user), [
            'name' => 'Updated Name', 'email' => $user->email, 'password' => '',
        ])->assertSessionHasNoErrors()->assertRedirect(route('backend.users.index'));
        $this->assertSame('Updated Name', $user->fresh()->name);
        $this->assertSame($originalPassword, $user->fresh()->password);

        $this->put(route('backend.users.update', $user), [
            'name' => 'Updated Name', 'email' => 'updated@example.com',
            'password' => 'Abcdefg!', 'password_confirmation' => 'Abcdefg!',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('Abcdefg!', $user->fresh()->password));
        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertSame('updated@example.com', $user->fresh()->email);

        $this->delete(route('backend.users.destroy', $user))->assertRedirect(route('backend.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertAuthenticatedAs($manager);
    }

    public function test_user_actions_reject_unauthorized_requests_and_protect_manager(): void
    {
        $manager = User::factory()->create();
        $user = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->put(route('backend.users.update', $user), [])->assertRedirect(route('login'));
        $this->delete(route('backend.users.destroy', $user))->assertRedirect(route('login'));
        $this->actingAs($user)->put(route('backend.users.update', $manager), [])->assertForbidden();
        $this->delete(route('backend.users.destroy', $manager))->assertForbidden();
        $this->actingAs($manager)->delete(route('backend.users.destroy', $manager))
            ->assertSessionHasErrors('user');
        $this->assertDatabaseCount('users', 2);
    }

    public function test_edit_rejects_duplicate_email_and_invalid_password_without_changing_account(): void
    {
        $manager = User::factory()->create();
        $user = User::factory()->create();
        config(['access.user_manager_id' => $manager->id]);
        $this->actingAs($manager)->put(route('backend.users.update', $user), [
            'name' => 'Changed', 'email' => $manager->email,
            'password' => 'weak', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
        $this->assertSame($user->name, $user->fresh()->name);
        $this->assertSame($user->email, $user->fresh()->email);
        $this->assertSame($user->password, $user->fresh()->password);
    }
}
