<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Team;

class HomeController extends Controller
{
    public function index()
    {
        $with = ['game', 'teamA', 'teamB'];

        $live = GameMatch::with($with)->where('status', 'live')->orderBy('begin_at')->take(4)->get();
        $upcoming = GameMatch::with($with)->where('status', 'scheduled')->orderBy('begin_at')->take(6)->get();
        $results = GameMatch::with($with)->where('status', 'finished')->orderByDesc('begin_at')->take(6)->get();

        $topTeams = Team::with('game')->orderByDesc('win_rate')->orderByDesc('rating')->take(6)->get();

        $stats = [
            'matches' => GameMatch::count(),
            'teams' => Team::count(),
            'players' => Player::count(),
            'live' => GameMatch::where('status', 'live')->count(),
        ];

        return view('home', [
            'games' => Game::all(),
            'live' => $live,
            'upcoming' => $upcoming,
            'results' => $results,
            'topTeams' => $topTeams,
            'stats' => $stats,
        ]);
    }
}
