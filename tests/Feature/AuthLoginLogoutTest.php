<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLoginLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret-pass',
        ])->assertRedirect(route('students.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_regenerates_the_session_id(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->get(route('login'));
        $oldSessionId = session()->getId();

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret-pass',
        ]);

        $this->assertNotSame($oldSessionId, session()->getId());
    }

    public function test_invalid_credentials_return_same_error_for_unknown_and_known_users(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->from(route('login'))->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'wrong-pass',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $wrongPasswordMessage = session('errors')->first('email');

        $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'nobody@example.com',
            'password' => 'wrong-pass',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $unknownUserMessage = session('errors')->first('email');

        $this->assertSame($wrongPasswordMessage, $unknownUserMessage);
        $this->assertGuest();
    }

    public function test_login_validates_required_fields(): void
    {
        $this->post(route('login.submit'), [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_logout_invalidates_session_and_blocks_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('students.index'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_logout(): void
    {
        $this->post(route('logout'))->assertRedirect(route('login'));
    }
}
