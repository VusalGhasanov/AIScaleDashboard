<?php

namespace App\Jobs;

use App\Services\VastaiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class StartVastaiInstance implements ShouldQueue
{
    use Queueable;

    public $job;

    /**
     * Create a new job instance.
     */
    public function __construct($job)
    {
        $this->job = $job;
    }

    /**
     * Execute the job.
     */
    public function handle(VastaiService $vastaiService): void
    {
        $instanceId = config('services.vastai.instance_id') ?? env('VASTAI_INSTANCE_ID');

        if (!$instanceId) {
            \Log::error('Vast.ai Instance ID not configured.');
            return;
        }

        $response = $vastaiService->startInstance($instanceId);

        if ($response->successful()) {
            \Log::info("Vast.ai instance {$instanceId} start command sent.");
        } else {
            \Log::error("Failed to start Vast.ai instance: " . $response->body());
        }
    }
}
