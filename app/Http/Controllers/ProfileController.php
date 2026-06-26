<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load(['favoriteGame', 'favoriteTeams.game']);

        $favoriteIds = $user->favoriteTeams->pluck('id');

        // Upcoming matches involving the user's favourite teams.
        $upcoming = collect();
        if ($favoriteIds->isNotEmpty()) {
            $upcoming = GameMatch::with(['game', 'teamA', 'teamB'])
                ->whereIn('status', ['live', 'scheduled'])
                ->where(fn ($q) => $q->whereIn('team_a_id', $favoriteIds)->orWhereIn('team_b_id', $favoriteIds))
                ->orderBy('begin_at')
                ->take(5)->get();
        }

        return view('profile', [
            'user' => $user,
            'games' => Game::all(),
            'upcoming' => $upcoming,
            'suggestedTeams' => Team::with('game')->orderByDesc('win_rate')->take(8)->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'bio' => ['nullable', 'string', 'max:280'],
            'favorite_game_id' => ['nullable', 'exists:games,id'],
            'steam_id' => ['nullable', 'string', 'max:64'],
            'dota_account_id' => ['nullable', 'string', 'max:64'],
            'avatar_color' => ['nullable', 'string', 'max:9'],
        ]);

        $user->update($data);

        return back()->with('status', 'Профиль обновлён.');
    }

    public function toggleFavorite(Team $team)
    {
        Auth::user()->favoriteTeams()->toggle($team->id);

        return back()->with('status', 'Список избранного обновлён.');
    }
}
