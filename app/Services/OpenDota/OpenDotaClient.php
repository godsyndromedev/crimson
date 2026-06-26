<?php

namespace App\Services\OpenDota;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Wrapper over the OpenDota API (free, Dota 2). Works with NO key up to the
 * public rate limit; an optional free key (OPENDOTA_KEY) raises the monthly
 * cap. Get one at https://www.opendota.com/api-keys.
 */
class OpenDotaClient
{
    public function __construct(
        private ?string $key = null,
        private string $baseUrl = '',
    ) {
        $this->key = $this->key ?? config('services.opendota.key');
        $this->baseUrl = $this->baseUrl ?: config('services.opendota.base_url');
    }

    protected function http(): PendingRequest
    {
        $request = Http::baseUrl($this->baseUrl)->acceptJson()->timeout(20)->retry(2, 600);

        return filled($this->key)
            ? $request->withQueryParameters(['api_key' => $this->key])
            : $request;
    }

    /**
     * Recent professional matches.
     *
     * @return array<int, array<string, mixed>>
     */
    public function proMatches(): array
    {
        $response = $this->http()->get('/proMatches');

        return $response->successful() ? $response->json() : [];
    }

    /**
     * Top professional teams (rating, wins, losses, logo).
     *
     * @return array<int, array<string, mixed>>
     */
    public function teams(): array
    {
        $response = $this->http()->get('/teams');

        return $response->successful() ? $response->json() : [];
    }
}
