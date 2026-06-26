<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Player extends Model
{
    protected $fillable = [
        'game_id', 'team_id', 'external_id', 'nickname', 'real_name', 'country',
        'role', 'avatar_url', 'rating', 'kd', 'adr', 'gpm', 'xpm',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'kd' => 'float',
            'adr' => 'float',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
