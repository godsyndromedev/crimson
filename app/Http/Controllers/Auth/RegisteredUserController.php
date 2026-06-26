<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register', ['games' => Game::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'favorite_game_id' => ['nullable', 'exists:games,id'],
        ]);

        $colors = ['#e11d2e', '#f0b232', '#34d399', '#6366f1', '#ec4899'];

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'favorite_game_id' => $data['favorite_game_id'] ?? null,
            'avatar_color' => $colors[array_rand($colors)],
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('profile')->with('status', 'Добро пожаловать в CRIMSON!');
    }
}
