<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VastaiService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://console.vast.ai/api/v0';

    public function __construct()
    {
        $this->apiKey = config('services.vastai.key');
    }

    /**
     * Start an existing instance.
     */
    public function startInstance(int $instanceId)
    {
        return Http::withHeaders([
            'Accept' => 'application/json',
            'x-api-key' => $this->apiKey,
        ])->put("{$this->baseUrl}/instances/{$instanceId}/", [
            'state' => 'running',
        ]);
    }

    /**
     * Stop an existing instance.
     */
    public function stopInstance(int $instanceId)
    {
        return Http::withHeaders([
            'Accept' => 'application/json',
            'x-api-key' => $this->apiKey,
        ])->put("{$this->baseUrl}/instances/{$instanceId}/", [
            'state' => 'stopped',
        ]);
    }

    /**
     * Get instance details.
     */
    public function getInstance(int $instanceId)
    {
        return Http::withHeaders([
            'Accept' => 'application/json',
            'x-api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/instances/{$instanceId}/");
    }

    /**
     * Rent a new instance (Search + Rent).
     * This is a complex operation, usually better to have a pre-configured instance.
     */
    public function rentInstance(array $filters)
    {
        // Placeholder for complex renting logic if needed
    }
}
