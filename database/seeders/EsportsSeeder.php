<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\MatchMap;
use App\Models\MatchPlayerStat;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class EsportsSeeder extends Seeder
{
    /** CS2 competitive maps in the current pool. */
    private array $cs2Maps = ['de_mirage', 'de_inferno', 'de_ancient', 'de_nuke', 'de_dust2', 'de_anubis', 'de_train'];

    private array $dotaHeroes = ['Invoker', 'Pudge', 'Juggernaut', 'Faceless Void', 'Storm Spirit', 'Mars', 'Tidehunter', 'Lion', 'Crystal Maiden', 'Templar Assassin', 'Magnus', 'Phantom Assassin'];

    public function run(): void
    {
        mt_srand(20260626); // deterministic demo data

        $cs2 = Game::create([
            'slug' => 'cs2', 'name' => 'Counter-Strike 2', 'short_name' => 'CS2',
            'accent' => '#f0b232', 'tagline' => 'Тактический шутер 5×5',
        ]);

        $dota2 = Game::create([
            'slug' => 'dota2', 'name' => 'Dota 2', 'short_name' => 'Dota 2',
            'accent' => '#d2422f', 'tagline' => 'MOBA 5×5',
        ]);

        $this->seedGame($cs2, $this->cs2Teams(), 'cs2');
        $this->seedGame($dota2, $this->dotaTeams(), 'dota2');
    }

    private function seedGame(Game $game, array $teamsData, string $kind): void
    {
        $teams = [];
        foreach ($teamsData as $td) {
            $team = $game->teams()->create([
                'name' => $td['name'],
                'slug' => Str::slug($td['name']),
                'acronym' => $td['acr'],
                'country' => $td['country'],
                'world_ranking' => $td['rank'],
                'rating' => $td['rating'],
                'source' => 'seed',
            ]);

            $roles = $kind === 'cs2'
                ? ['IGL', 'AWPer', 'Rifler', 'Support', 'Entry']
                : ['Carry', 'Mid', 'Offlane', 'Soft Support', 'Hard Support'];

            foreach ($td['roster'] as $i => $nick) {
                $team->players()->create([
                    'game_id' => $game->id,
                    'nickname' => $nick,
                    'country' => $td['country'],
                    'role' => $roles[$i] ?? null,
                    'rating' => $kind === 'cs2' ? round(mt_rand(95, 130) / 100, 2) : null,
                    'kd' => $kind === 'cs2' ? round(mt_rand(95, 135) / 100, 2) : null,
                    'adr' => $kind === 'cs2' ? mt_rand(65, 92) : null,
                    'gpm' => $kind === 'dota2' ? mt_rand(420, 720) : null,
                    'xpm' => $kind === 'dota2' ? mt_rand(420, 760) : null,
                ]);
            }

            $teams[] = $team;
        }

        $tournaments = $kind === 'cs2'
            ? ['IEM Katowice 2026', 'BLAST Premier Spring', 'PGL Major Copenhagen', 'ESL Pro League S23']
            : ['The International 2026', 'ESL One Birmingham', 'DreamLeague S27', 'Riyadh Masters'];

        $stages = ['Group A', 'Group B', 'Playoffs', 'Quarter-final', 'Semi-final', 'Grand Final'];

        // Finished matches (last 40 days)
        for ($i = 0; $i < 16; $i++) {
            [$a, $b] = $this->pickPair($teams);
            $beginAt = Carbon::now()->subDays(mt_rand(1, 40))->setTime(mt_rand(12, 22), [0, 15, 30, 45][mt_rand(0, 3)]);
            $this->makeMatch($game, $a, $b, 'finished', $beginAt, $kind,
                $tournaments[array_rand($tournaments)], $stages[array_rand($stages)]);
        }

        // Live matches
        for ($i = 0; $i < 2; $i++) {
            [$a, $b] = $this->pickPair($teams);
            $this->makeMatch($game, $a, $b, 'live', Carbon::now()->subMinutes(mt_rand(20, 70)), $kind,
                $tournaments[array_rand($tournaments)], 'Playoffs');
        }

        // Upcoming matches (next 12 days)
        for ($i = 0; $i < 7; $i++) {
            [$a, $b] = $this->pickPair($teams);
            $beginAt = Carbon::now()->addDays(mt_rand(0, 12))->setTime(mt_rand(12, 22), [0, 30][mt_rand(0, 1)]);
            $this->makeMatch($game, $a, $b, 'scheduled', $beginAt, $kind,
                $tournaments[array_rand($tournaments)], $stages[array_rand($stages)]);
        }

        // Recompute aggregate records from finished matches
        foreach ($teams as $team) {
            $wins = GameMatch::where('status', 'finished')->where('winner_team_id', $team->id)->count();
            $played = GameMatch::where('status', 'finished')
                ->where(fn ($q) => $q->where('team_a_id', $team->id)->orWhere('team_b_id', $team->id))
                ->count();
            $team->update([
                'wins' => $wins,
                'losses' => $played - $wins,
                'win_rate' => $played ? round($wins / $played * 100, 1) : 0,
            ]);
        }
    }

    private function makeMatch(Game $game, Team $a, Team $b, string $status, Carbon $beginAt, string $kind, string $tournament, string $stage): void
    {
        $bestOf = $kind === 'cs2' ? [1, 3, 3, 3, 5][mt_rand(0, 4)] : [2, 3, 3, 3][mt_rand(0, 3)];
        $needed = (int) floor($bestOf / 2) + 1;

        $match = GameMatch::create([
            'game_id' => $game->id,
            'source' => 'seed',
            'status' => $status,
            'best_of' => $bestOf,
            'tournament_name' => $tournament,
            'tournament_tier' => ['S', 'S', 'A'][mt_rand(0, 2)],
            'stage' => $stage,
            'team_a_id' => $a->id,
            'team_b_id' => $b->id,
            'begin_at' => $beginAt,
            'end_at' => $status === 'finished' ? (clone $beginAt)->addMinutes(mt_rand(45, 160)) : null,
            'stream_url' => 'https://twitch.tv/'.($kind === 'cs2' ? 'esl_csgo' : 'dota2ti'),
        ]);

        if ($status === 'scheduled') {
            return;
        }

        // Decide winner (finished) or current leader (live)
        $aStronger = $a->rating >= $b->rating;
        $aWins = $aStronger ? mt_rand(0, 100) < 62 : mt_rand(0, 100) < 38;

        $aScore = 0;
        $bScore = 0;
        $mapsToPlay = $status === 'live' ? mt_rand(1, $needed) : null;
        $position = 1;

        while (true) {
            $mapWinnerIsA = $status === 'finished'
                ? ($aWins ? $aScore < $needed : $bScore < $needed) && $this->mapGoesTo($aWins, $aScore, $bScore, $needed)
                : (mt_rand(0, 100) < ($aStronger ? 58 : 42));

            // Map score
            if ($kind === 'cs2') {
                $win = mt_rand(0, 100) < 18 ? mt_rand(16, 19) : 13;             // OT sometimes
                $lose = $win === 13 ? mt_rand(3, 11) : $win - mt_rand(1, 2);
            } else {
                $win = mt_rand(28, 52);  // kills as the per-game score
                $lose = mt_rand(12, $win - 3);
            }

            $aRounds = $mapWinnerIsA ? $win : $lose;
            $bRounds = $mapWinnerIsA ? $lose : $win;

            $map = MatchMap::create([
                'match_id' => $match->id,
                'position' => $position,
                'name' => $kind === 'cs2' ? $this->cs2Maps[($position - 1) % count($this->cs2Maps)] : 'Игра '.$position,
                'team_a_rounds' => $aRounds,
                'team_b_rounds' => $bRounds,
                'winner_team_id' => $mapWinnerIsA ? $a->id : $b->id,
                'duration_seconds' => mt_rand(1800, 3600),
            ]);

            $this->makePlayerStats($match, $map, $a, $b, $kind);

            $mapWinnerIsA ? $aScore++ : $bScore++;
            $position++;

            if ($status === 'finished' && ($aScore === $needed || $bScore === $needed)) {
                break;
            }
            if ($status === 'live' && ($position - 1) >= $mapsToPlay) {
                break;
            }
            if ($position > $bestOf) {
                break;
            }
        }

        $match->update([
            'team_a_score' => $aScore,
            'team_b_score' => $bScore,
            'winner_team_id' => $status === 'finished' ? ($aScore > $bScore ? $a->id : $b->id) : null,
        ]);
    }

    private function mapGoesTo(bool $aWins, int $aScore, int $bScore, int $needed): bool
    {
        // Bias map outcomes toward the eventual winner, with upsets.
        return $aWins ? mt_rand(0, 100) < 66 : mt_rand(0, 100) < 34;
    }

    private function makePlayerStats(GameMatch $match, MatchMap $map, Team $a, Team $b, string $kind): void
    {
        foreach ([$a, $b] as $team) {
            foreach ($team->players as $player) {
                if ($kind === 'cs2') {
                    $kills = mt_rand(10, 30);
                    MatchPlayerStat::create([
                        'match_id' => $match->id,
                        'player_id' => $player->id,
                        'team_id' => $team->id,
                        'kills' => $kills,
                        'deaths' => mt_rand(8, 24),
                        'assists' => mt_rand(2, 10),
                        'adr' => mt_rand(55, 110),
                        'rating' => round(mt_rand(70, 160) / 100, 2),
                    ]);
                } else {
                    MatchPlayerStat::create([
                        'match_id' => $match->id,
                        'player_id' => $player->id,
                        'team_id' => $team->id,
                        'kills' => mt_rand(2, 18),
                        'deaths' => mt_rand(1, 12),
                        'assists' => mt_rand(4, 26),
                        'net_worth' => mt_rand(9000, 32000),
                        'gpm' => mt_rand(380, 820),
                        'xpm' => mt_rand(380, 860),
                        'hero_or_agent' => $this->dotaHeroes[array_rand($this->dotaHeroes)],
                    ]);
                }
            }
        }
    }

    /** @return array{0: Team, 1: Team} */
    private function pickPair(array $teams): array
    {
        $a = $teams[array_rand($teams)];
        do {
            $b = $teams[array_rand($teams)];
        } while ($b->id === $a->id);

        return [$a, $b];
    }

    private function cs2Teams(): array
    {
        return [
            ['name' => 'Natus Vincere', 'acr' => 'NAVI', 'country' => 'UA', 'rank' => 1, 'rating' => 1.18, 'roster' => ['Aleksib', 'iM', 'b1t', 'jL', 'w0nderful']],
            ['name' => 'Team Vitality', 'acr' => 'VIT', 'country' => 'FR', 'rank' => 2, 'rating' => 1.21, 'roster' => ['apEX', 'ZywOo', 'flameZ', 'mezii', 'ropz']],
            ['name' => 'FaZe Clan', 'acr' => 'FAZE', 'country' => 'EU', 'rank' => 3, 'rating' => 1.12, 'roster' => ['karrigan', 'rain', 'frozen', 'broky', 'jcobbb']],
            ['name' => 'G2 Esports', 'acr' => 'G2', 'country' => 'EU', 'rank' => 4, 'rating' => 1.10, 'roster' => ['NiKo', 'huNter-', 'hooxi', 'Snax', 'malbsMd']],
            ['name' => 'Team Spirit', 'acr' => 'SPIRIT', 'country' => 'RU', 'rank' => 5, 'rating' => 1.15, 'roster' => ['chopper', 'sh1ro', 'magixx', 'zont1x', 'donk']],
            ['name' => 'MOUZ', 'acr' => 'MOUZ', 'country' => 'EU', 'rank' => 6, 'rating' => 1.09, 'roster' => ['Jimpphat', 'Brollan', 'xertioN', 'Spinx', 'torzsi']],
            ['name' => 'The MongolZ', 'acr' => 'MGLZ', 'country' => 'MN', 'rank' => 7, 'rating' => 1.08, 'roster' => ['bLitz', '910', 'Techno', 'Senzu', 'mzinho']],
            ['name' => 'Astralis', 'acr' => 'AST', 'country' => 'DK', 'rank' => 9, 'rating' => 1.04, 'roster' => ['device', 'stavn', 'jabbi', 'Staehr', 'br0']],
        ];
    }

    private function dotaTeams(): array
    {
        return [
            ['name' => 'Team Spirit', 'acr' => 'TS', 'country' => 'RU', 'rank' => 1, 'rating' => 1.22, 'roster' => ['Yatoro', 'Larl', 'Collapse', 'Mira', 'Miposhka']],
            ['name' => 'Gaimin Gladiators', 'acr' => 'GG', 'country' => 'EU', 'rank' => 2, 'rating' => 1.14, 'roster' => ['dyrachyo', 'Quinn', 'Ace', 'tOfu', 'Seleri']],
            ['name' => 'Team Falcons', 'acr' => 'FLCN', 'country' => 'SA', 'rank' => 3, 'rating' => 1.18, 'roster' => ['skiter', 'Malr1ne', 'ATF', 'Cr1t-', 'Sneyking']],
            ['name' => 'BetBoom Team', 'acr' => 'BB', 'country' => 'RU', 'rank' => 4, 'rating' => 1.12, 'roster' => ['gpk', 'Pure', 'Ax', 'Save-', 'MieRo']],
            ['name' => 'Tundra Esports', 'acr' => 'TUN', 'country' => 'EU', 'rank' => 5, 'rating' => 1.10, 'roster' => ['bzm', 'Nine', '33', 'Saksa', 'Whitemon']],
            ['name' => 'Xtreme Gaming', 'acr' => 'XG', 'country' => 'CN', 'rank' => 6, 'rating' => 1.13, 'roster' => ['Xm', 'Ame', 'Xxs', 'xNova', 'NothingToSay']],
            ['name' => 'Team Liquid', 'acr' => 'LIQ', 'country' => 'EU', 'rank' => 7, 'rating' => 1.07, 'roster' => ['Nisha', 'miCKe', 'Boxi', 'Insania', 'zai']],
            ['name' => 'PSG.LGD', 'acr' => 'LGD', 'country' => 'CN', 'rank' => 8, 'rating' => 1.05, 'roster' => ['planet', 'Aniki', 'y`', 'Faith_bian', 'XinQ']],
        ];
    }
}
