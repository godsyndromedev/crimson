<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\MatchMap;
use App\Models\MatchPlayerStat;
use App\Models\Player;
use App\Models\Team;
use App\Support\Charts;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::all();
        $gameSlug = $request->query('game', 'cs2');
        $game = $games->firstWhere('slug', $gameSlug) ?? $games->first();

        $kpis = [
            'matches' => GameMatch::where('game_id', $game->id)->where('status', 'finished')->count(),
            'teams' => Team::where('game_id', $game->id)->count(),
            'live' => GameMatch::where('game_id', $game->id)->where('status', 'live')->count(),
            'upcoming' => GameMatch::where('game_id', $game->id)->where('status', 'scheduled')->count(),
        ];

        // ── Activity: matches per day over the last 14 days ──────────
        $days = collect(range(13, 0))->map(fn ($d) => Carbon::now()->subDays($d)->startOfDay());
        $counts = GameMatch::where('game_id', $game->id)
            ->whereIn('status', ['finished', 'live'])
            ->where('begin_at', '>=', Carbon::now()->subDays(13)->startOfDay())
            ->selectRaw('date(begin_at) as d, count(*) as c')
            ->groupBy('d')->pluck('c', 'd');

        $areaChart = Charts::area(
            $days->map(fn ($d) => $d->format('d.m'))->values()->all(),
            [[
                'name' => 'Сыграно матчей',
                'data' => $days->map(fn ($d) => (int) ($counts[$d->format('Y-m-d')] ?? 0))->values()->all(),
            ]],
        );

        // ── Win-rate ranking (top 8, highest on top) ────────────────
        $top = Team::where('game_id', $game->id)->orderByDesc('win_rate')->take(8)->get();
        $ranked = $top->reverse()->values();
        $barChart = Charts::bar(
            $ranked->pluck('name')->all(),
            $ranked->pluck('win_rate')->map(fn ($w) => round((float) $w, 1))->all(),
            'Win rate, %',
        );

        // ── Pick distribution (maps for CS2, heroes for Dota2) ──────
        if ($game->slug === 'cs2') {
            $picks = MatchMap::whereHas('match', fn ($q) => $q->where('game_id', $game->id))
                ->selectRaw('name, count(*) as c')->groupBy('name')->orderByDesc('c')->take(7)->get();
            $pickTitle = 'Карты — частота';
            $pickSub = 'Сколько раз карта попадала в игру';
            $donut = Charts::donut(
                $picks->pluck('name')->map(fn ($n) => str_replace('de_', '', $n))->all(),
                $picks->pluck('c')->map(fn ($c) => (int) $c)->all(),
            );
        } else {
            $picks = MatchPlayerStat::whereHas('match', fn ($q) => $q->where('game_id', $game->id))
                ->whereNotNull('hero_or_agent')
                ->selectRaw('hero_or_agent, count(*) as c')->groupBy('hero_or_agent')->orderByDesc('c')->take(7)->get();
            $pickTitle = 'Герои — пики';
            $pickSub = 'Самые выбираемые герои';
            $donut = Charts::donut(
                $picks->pluck('hero_or_agent')->all(),
                $picks->pluck('c')->map(fn ($c) => (int) $c)->all(),
            );
        }

        // ── Top players ─────────────────────────────────────────────
        $isCs2 = $game->slug === 'cs2';
        $topPlayers = Player::with('team')
            ->where('game_id', $game->id)
            ->orderByDesc($isCs2 ? 'rating' : 'gpm')
            ->take(8)->get();

        return view('analytics', [
            'games' => $games,
            'game' => $game,
            'gameSlug' => $game->slug,
            'kpis' => $kpis,
            'areaChart' => $areaChart,
            'barChart' => $barChart,
            'donut' => $donut,
            'pickTitle' => $pickTitle,
            'pickSub' => $pickSub,
            'topPlayers' => $topPlayers,
            'isCs2' => $isCs2,
        ]);
    }
}
