<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $gameSlug = $request->query('game');

        $teams = Team::with('game')
            ->when($gameSlug, fn ($q) => $q->whereHas('game', fn ($g) => $g->where('slug', $gameSlug)))
            ->orderByRaw('world_ranking is null, world_ranking')
            ->get();

        return view('teams.index', [
            'teams' => $teams,
            'games' => Game::all(),
            'gameSlug' => $gameSlug,
        ]);
    }

    public function show(Team $team)
    {
        $team->load(['game', 'players']);

        $recent = $team->matches()
            ->with(['game', 'teamA', 'teamB'])
            ->where('status', 'finished')
            ->take(10)
            ->get();

        return view('teams.show', [
            'team' => $team,
            'recent' => $recent,
        ]);
    }
}
