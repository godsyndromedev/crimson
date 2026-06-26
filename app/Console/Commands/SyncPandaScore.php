<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Team;
use App\Services\PandaScore\PandaScoreClient;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class SyncPandaScore extends Command
{
    protected $signature = 'crimson:sync-pandascore {game? : cs2 or dota2 (default: both)}';

    protected $description = 'Импорт матчей CS2 и Dota 2 из PandaScore (расписание, результаты, команды)';

    /** Our slug → PandaScore videogame slug. */
    private array $videogames = ['cs2' => 'csgo', 'dota2' => 'dota2'];

    private array $statusMap = [
        'not_started' => 'scheduled',
        'running' => 'live',
        'finished' => 'finished',
        'canceled' => 'scheduled',
        'postponed' => 'scheduled',
    ];

    public function handle(PandaScoreClient $client): int
    {
        if (! $client->configured()) {
            $this->warn('PANDASCORE_TOKEN не задан — пропускаю. Зарегистрируйтесь: https://app.pandascore.co/signup');

            return self::SUCCESS;
        }

        $only = $this->argument('game');
        $imported = 0;

        foreach ($this->videogames as $slug => $videogame) {
            if ($only && $only !== $slug) {
                continue;
            }

            $game = Game::firstWhere('slug', $slug);
            if (! $game) {
                $this->warn("Игра {$slug} не найдена в БД, пропускаю.");

                continue;
            }

            foreach (['past', 'running', 'upcoming'] as $filter) {
                $matches = $client->matches($videogame, $filter, 50);
                foreach ($matches as $payload) {
                    if ($this->importMatch($game, $payload)) {
                        $imported++;
                    }
                }
                $this->line("  {$slug}/{$filter}: ".count($matches)." матчей получено");
            }
        }

        $this->info("PandaScore: импортировано/обновлено {$imported} матчей.");

        return self::SUCCESS;
    }

    private function importMatch(Game $game, array $m): bool
    {
        $opponents = collect($m['opponents'] ?? [])->pluck('opponent')->filter()->values();
        if ($opponents->count() < 2) {
            return false; // TBD / placeholder match
        }

        $teamA = $this->upsertTeam($game, $opponents[0]);
        $teamB = $this->upsertTeam($game, $opponents[1]);

        $results = collect($m['results'] ?? [])->keyBy('team_id');
        $scoreA = (int) ($results[$teamA->external_id]['score'] ?? 0);
        $scoreB = (int) ($results[$teamB->external_id]['score'] ?? 0);

        $winnerId = $m['winner_id'] ?? null;
        $winnerTeamId = match ((string) $winnerId) {
            (string) $teamA->external_id => $teamA->id,
            (string) $teamB->external_id => $teamB->id,
            default => null,
        };

        GameMatch::updateOrCreate(
            ['source' => 'pandascore', 'external_id' => (string) $m['id']],
            [
                'game_id' => $game->id,
                'status' => $this->statusMap[$m['status'] ?? ''] ?? 'scheduled',
                'best_of' => (int) ($m['number_of_games'] ?? 1),
                'tournament_name' => data_get($m, 'league.name') ?? ($m['name'] ?? null),
                'stage' => data_get($m, 'serie.full_name'),
                'team_a_id' => $teamA->id,
                'team_b_id' => $teamB->id,
                'team_a_score' => $scoreA,
                'team_b_score' => $scoreB,
                'winner_team_id' => $winnerTeamId,
                'begin_at' => isset($m['begin_at']) ? Carbon::parse($m['begin_at']) : null,
                'end_at' => isset($m['end_at']) ? Carbon::parse($m['end_at']) : null,
                'stream_url' => data_get($m, 'streams_list.0.raw_url'),
            ],
        );

        return true;
    }

    private function upsertTeam(Game $game, array $op): Team
    {
        $country = $op['location'] ?? null;
        if ($country && strlen($country) !== 2) {
            $country = null;
        }

        return Team::updateOrCreate(
            ['game_id' => $game->id, 'external_id' => (string) $op['id']],
            [
                'source' => 'pandascore',
                'name' => $op['name'] ?? ('Team '.$op['id']),
                'slug' => Str::slug(($op['name'] ?? 'team').'-'.$op['id']),
                'acronym' => $op['acronym'] ?? null,
                'logo_url' => $op['image_url'] ?? null,
                'country' => $country,
            ],
        );
    }
}
