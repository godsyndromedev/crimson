<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameMatch;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('status', 'upcoming');   // upcoming | results
        $gameSlug = $request->query('game');            // cs2 | dota2 | null
        $q = trim((string) $request->query('q', ''));

        $query = GameMatch::with(['game', 'teamA', 'teamB'])->forGame($gameSlug);

        if ($tab === 'results') {
            $query->where('status', 'finished')->orderByDesc('begin_at');
        } else {
            $query->whereIn('status', ['live', 'scheduled'])
                ->orderByRaw("CASE status WHEN 'live' THEN 0 ELSE 1 END")
                ->orderBy('begin_at');
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->whereHas('teamA', fn ($t) => $t->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('teamB', fn ($t) => $t->where('name', 'like', "%{$q}%"))
                    ->orWhere('tournament_name', 'like', "%{$q}%");
            });
        }

        return view('matches.index', [
            'matches' => $query->paginate(12)->withQueryString(),
            'games' => Game::all(),
            'tab' => $tab,
            'gameSlug' => $gameSlug,
            'q' => $q,
        ]);
    }

    public function show(GameMatch $match)
    {
        $match->load([
            'game', 'winner',
            'teamA.players', 'teamB.players',
            'maps.winner',
            'playerStats.player', 'playerStats.team',
        ]);

        // Aggregate per-player stats across all maps of the match.
        $aggregate = $match->playerStats
            ->groupBy('player_id')
            ->map(function ($rows) {
                $first = $rows->first();

                return (object) [
                    'player' => $first->player,
                    'team_id' => $first->team_id,
                    'kills' => $rows->sum('kills'),
                    'deaths' => $rows->sum('deaths'),
                    'assists' => $rows->sum('assists'),
                    'adr' => round((float) $rows->avg('adr')),
                    'rating' => round((float) $rows->avg('rating'), 2),
                    'gpm' => round((float) $rows->avg('gpm')),
                    'net_worth' => (int) $rows->max('net_worth'),
                    'hero' => $rows->last()->hero_or_agent,
                ];
            });

        $rosterA = $aggregate->where('team_id', $match->team_a_id)->sortByDesc(fn ($r) => $r->kills)->values();
        $rosterB = $aggregate->where('team_id', $match->team_b_id)->sortByDesc(fn ($r) => $r->kills)->values();

        return view('matches.show', [
            'match' => $match,
            'rosterA' => $rosterA,
            'rosterB' => $rosterB,
            'isCs2' => $match->game->slug === 'cs2',
        ]);
    }
}
