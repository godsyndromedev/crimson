<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchPlayerStat extends Model
{
    protected $fillable = [
        'match_id', 'player_id', 'team_id', 'kills', 'deaths', 'assists',
        'adr', 'rating', 'net_worth', 'gpm', 'xpm', 'hero_or_agent',
    ];

    protected function casts(): array
    {
        return [
            'adr' => 'float',
            'rating' => 'float',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function getKdaAttribute(): string
    {
        return "{$this->kills}/{$this->deaths}/{$this->assists}";
    }
}
