<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDisciplineManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $player;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin',
            'nickname' => 'admin_games',
            'email' => 'admin-games@test.local',
            'password' => bcrypt('SecretPass2026'),
            'role' => 'admin',
        ]);

        $this->player = User::create([
            'name' => 'Player',
            'nickname' => 'player_games',
            'email' => 'player-games@test.local',
            'password' => bcrypt('SecretPass2026'),
            'role' => 'player',
        ]);
    }

    public function test_admin_can_create_update_and_hide_a_game_discipline(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.games.store'), [
                'name' => 'Counter-Strike 2',
                'short_name' => 'CS2',
                'slug' => 'counter-strike-2',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $game = Game::where('slug', 'counter-strike-2')->firstOrFail();

        $this->assertTrue($game->is_active);

        $this->actingAs($this->admin)
            ->patch(route('admin.games.update', $game), [
                'name' => 'Counter-Strike 2',
                'short_name' => 'CS2',
                'slug' => 'counter-strike-2',
            ])
            ->assertRedirect();

        $this->actingAs($this->admin)
            ->patch(route('admin.games.toggle', $game))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse($game->fresh()->is_active);
    }

    public function test_non_admin_cannot_manage_game_disciplines(): void
    {
        $this->actingAs($this->player)
            ->post(route('admin.games.store'), [
                'name' => 'VALORANT',
                'short_name' => 'VAL',
                'slug' => 'valorant',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('games', ['slug' => 'valorant']);
    }
}
