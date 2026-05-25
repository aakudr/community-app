<?php

namespace Tests\Feature;

use App\Models\Invite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InviteAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_allows_registration_from_a_valid_invite(): void
    {
        $creator = User::factory()->create();
        $invite = Invite::factory()->create([
            'email' => 'test@example.com',
            'token' => Invite::generateToken(),
            'expires_at' => now()->addDays(7),
            'created_by' => $creator->id,
        ]);

        $this->get(route('register.invite', $invite->token))
            ->assertOk()
            ->assertSee('Create your account');

        $this->post(route('register.store'), [
            'token' => $invite->token,
            'name' => 'Invited User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Invited User',
        ]);

        $this->assertDatabaseMissing('invites', [
            'token' => $invite->token,
            'used_at' => null,
        ]);
    }

    public function test_it_rejects_expired_or_used_invites(): void
    {
        $creator = User::factory()->create();

        $expiredInvite = Invite::factory()->create([
            'token' => Invite::generateToken(),
            'expires_at' => now()->subDay(),
            'created_by' => $creator->id,
        ]);

        $usedInvite = Invite::factory()->create([
            'token' => Invite::generateToken(),
            'used_at' => now()->subMinute(),
            'expires_at' => now()->addDay(),
            'created_by' => $creator->id,
        ]);

        $this->get(route('register.invite', $expiredInvite->token))
            ->assertGone()
            ->assertSee('Invite unavailable');

        $this->get(route('register.invite', $usedInvite->token))
            ->assertGone()
            ->assertSee('Invite unavailable');
    }

    public function test_login_and_logout_work(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_invite_create_command_outputs_a_link(): void
    {
        User::factory()->create();

        $this->artisan('invite:create', ['email' => 'test@example.com'])
            ->expectsOutputToContain('http://localhost/invite/')
            ->assertSuccessful();

        $this->assertDatabaseHas('invites', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_invites_clean_command_deletes_expired_invites(): void
    {
        $creator = User::factory()->create();

        $expiredInvite = Invite::factory()->create([
            'expires_at' => now()->subDay(),
            'created_by' => $creator->id,
        ]);

        $activeInvite = Invite::factory()->create([
            'expires_at' => now()->addDay(),
            'created_by' => $creator->id,
        ]);

        $this->artisan('invites:clean')
            ->expectsOutput('Deleted 1 expired invites.')
            ->assertSuccessful();

        $this->assertDatabaseMissing('invites', ['id' => $expiredInvite->id]);
        $this->assertDatabaseHas('invites', ['id' => $activeInvite->id]);
    }
}
