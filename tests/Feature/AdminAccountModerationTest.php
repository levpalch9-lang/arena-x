<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccountModerationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $player;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin',
            'nickname' => 'admin_moderation',
            'email' => 'admin-moderation@test.local',
            'password' => bcrypt('SecretPass2026'),
            'role' => 'admin',
        ]);

        $this->player = User::create([
            'name' => 'Player',
            'nickname' => 'player_moderation',
            'email' => 'player-moderation@test.local',
            'password' => bcrypt('SecretPass2026'),
            'role' => 'player',
        ]);
    }

    public function test_admin_can_suspend_and_restore_another_account(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.users.suspension', $this->player))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $this->player->id, 'is_suspended' => true]);

        $this->actingAs($this->admin)
            ->patch(route('admin.users.suspension', $this->player))
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $this->player->id, 'is_suspended' => false]);
    }

    public function test_suspended_account_cannot_log_in(): void
    {
        $this->player->update(['is_suspended' => true]);

        $this->post(route('login.store'), [
            'email' => $this->player->email,
            'password' => 'SecretPass2026',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_existing_session_is_terminated(): void
    {
        $this->player->update(['is_suspended' => true]);

        $this->actingAs($this->player)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_cannot_suspend_themselves_or_the_last_active_admin(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.users.suspension', $this->admin))
            ->assertStatus(422);

        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'is_suspended' => false]);
    }
}
