<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(EsportsSeeder::class);

        User::factory()->create([
            'name' => 'Demo Analyst',
            'email' => 'demo@crimson.gg',
            'password' => bcrypt('password'),
            'favorite_game_id' => \App\Models\Game::where('slug', 'cs2')->value('id'),
            'avatar_color' => '#e11d2e',
            'bio' => 'Слежу за CS2 и Dota 2. Демо-аккаунт.',
        ]);
    }
}
