<?php

namespace App\Services\PandaScore;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Thin wrapper over the PandaScore REST API (free tier: schedules, results,
 * teams & players for CS2 and Dota 2). Register a free token at
 * https://app.pandascore.co/signup and set PANDASCORE_TOKEN in .env.
 */
class PandaScoreClient
{
    public function __construct(
        private ?string $token = null,
        private string $baseUrl = '',
    ) {
        $this->token = $this->token ?? config('services.pandascore.token');
        $this->baseUrl = $this->baseUrl ?: config('services.pandascore.base_url');
    }

    public function configured(): bool
    {
        return filled($this->token);
    }

    protected function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->withToken($this->token)
            ->acceptJson()
            ->timeout(20)
            ->retry(2, 500);
    }

    /**
     * Fetch matches for a videogame.
     *
     * @param  string  $videogame  PandaScore slug: 'csgo' (CS2) or 'dota2'
     * @param  string  $filter     'past' | 'running' | 'upcoming'
     * @return array<int, array<string, mixed>>
     */
    public function matches(string $videogame, string $filter = 'past', int $perPage = 50): array
    {
        $response = $this->http()->get("/{$videogame}/matches/{$filter}", [
            'per_page' => $perPage,
            'sort' => $filter === 'past' ? '-begin_at' : 'begin_at',
        ]);

        return $response->successful() ? $response->json() : [];
    }
}
