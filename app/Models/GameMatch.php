<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameMatch extends Model
{
    /** "match" is a PHP keyword, so the model is GameMatch on table "matches". */
    protected $table = 'matches';

    protected $fillable = [
        'game_id', 'external_id', 'source', 'status', 'best_of',
        'tournament_name', 'tournament_tier', 'stage',
        'team_a_id', 'team_b_id', 'team_a_score', 'team_b_score', 'winner_team_id',
        'begin_at', 'end_at', 'stream_url',
    ];

    protected function casts(): array
    {
        return [
            'begin_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function teamA(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_a_id');
    }

    public function teamB(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_b_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function maps(): HasMany
    {
        return $this->hasMany(MatchMap::class, 'match_id')->orderBy('position');
    }

    public function playerStats(): HasMany
    {
        return $this->hasMany(MatchPlayerStat::class, 'match_id');
    }

    public function getIsLiveAttribute(): bool
    {
        return $this->status === 'live';
    }

    public function getIsFinishedAttribute(): bool
    {
        return $this->status === 'finished';
    }

    public function getIsScheduledAttribute(): bool
    {
        return $this->status === 'scheduled';
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeForGame(Builder $query, ?string $slug): Builder
    {
        return $query->when($slug, fn (Builder $q) => $q->whereHas('game', fn ($g) => $g->where('slug', $slug)));
    }
}
