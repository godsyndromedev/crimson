<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'game_id', 'external_id', 'source', 'name', 'slug', 'acronym',
        'logo_url', 'country', 'world_ranking', 'wins', 'losses', 'win_rate', 'rating',
    ];

    protected function casts(): array
    {
        return [
            'win_rate' => 'float',
            'rating' => 'float',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function homeMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'team_a_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'team_b_id');
    }

    /** All matches this team appears in, newest first. */
    public function matches(): Builder
    {
        return GameMatch::query()
            ->where('team_a_id', $this->id)
            ->orWhere('team_b_id', $this->id)
            ->orderByDesc('begin_at');
    }

    public function getTotalMatchesAttribute(): int
    {
        return (int) $this->wins + (int) $this->losses;
    }

    public function getInitialsAttribute(): string
    {
        return $this->acronym ?: mb_strtoupper(mb_substr($this->name, 0, 3));
    }
}
