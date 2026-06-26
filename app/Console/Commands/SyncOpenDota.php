<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Team;
use App\Services\OpenDota\OpenDotaClient;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class SyncOpenDota extends Command
{
    protected $signature = 'crimson:sync-opendota {--matches=100 : сколько последних про-матчей импортировать}';

    protected $description = 'Импорт про-матчей и команд Dota 2 из OpenDota (работает без ключа)';

    public function handle(OpenDotaClient $client): int
    {
        $game = Game::firstWhere('slug', 'dota2');
        if (! $game) {
            $this->error('Игра dota2 не найдена в БД. Запустите db:seed.');

            return self::FAILURE;
        }

        // ── Teams (rating, record, logo) ────────────────────────────
        $teams = collect($client->teams())
            ->sortByDesc('rating')
            ->take(60);

        foreach ($teams as $t) {
            if (empty($t['team_id']) || empty($t['name'])) {
                continue;
            }
            $wins = (int) ($t['wins'] ?? 0);
            $losses = (int) ($t['losses'] ?? 0);
            $played = $wins + $losses;

            Team::updateOrCreate(
                ['game_id' => $game->id, 'external_id' => (string) $t['team_id']],
                [
                    'source' => 'opendota',
                    'name' => $t['name'],
                    'slug' => Str::slug($t['name'].'-'.$t['team_id']),
                    'acronym' => $t['tag'] ?? null,
                    'logo_url' => $t['logo_url'] ?? null,
                    'rating' => round((float) ($t['rating'] ?? 0), 2),
                    'wins' => $wins,
                    'losses' => $losses,
                    'win_rate' => $played ? round($wins / $played * 100, 1) : 0,
                ],
            );
        }
        $this->line('  Команд получено: '.$teams->count());

        // ── Pro matches ─────────────────────────────────────────────
        $matches = collect($client->proMatches())->take((int) $this->option('matches'));
        $imported = 0;

        foreach ($matches as $m) {
            $radiant = $this->upsertTeam($game, $m['radiant_team_id'] ?? null, $m['radiant_name'] ?? null);
            $dire = $this->upsertTeam($game, $m['dire_team_id'] ?? null, $m['dire_name'] ?? null);

            if (! $radiant || ! $dire) {
                continue;
            }

            $radiantWin = (bool) ($m['radiant_win'] ?? false);

            GameMatch::updateOrCreate(
                ['source' => 'opendota', 'external_id' => (string) $m['match_id']],
                [
                    'game_id' => $game->id,
                    'status' => 'finished',
                    'best_of' => 1,
                    'tournament_name' => $m['league_name'] ?? 'Pro Match',
                    'team_a_id' => $radiant->id,
                    'team_b_id' => $dire->id,
                    'team_a_score' => (int) ($m['radiant_score'] ?? 0),
                    'team_b_score' => (int) ($m['dire_score'] ?? 0),
                    'winner_team_id' => $radiantWin ? $radiant->id : $dire->id,
                    'begin_at' => isset($m['start_time']) ? Carbon::createFromTimestamp($m['start_time']) : null,
                    'end_at' => isset($m['start_time'], $m['duration'])
                        ? Carbon::createFromTimestamp($m['start_time'] + $m['duration'])
                        : null,
                ],
            );
            $imported++;
        }

        $this->info("OpenDota: импортировано/обновлено {$imported} матчей Dota 2.");

        return self::SUCCESS;
    }

    private function upsertTeam(Game $game, $teamId, ?string $name): ?Team
    {
        if (empty($teamId)) {
            return null;
        }

        return Team::updateOrCreate(
            ['game_id' => $game->id, 'external_id' => (string) $teamId],
            [
                'source' => 'opendota',
                'name' => $name ?: ('Team '.$teamId),
                'slug' => Str::slug(($name ?: 'team').'-'.$teamId),
            ],
        );
    }
}
