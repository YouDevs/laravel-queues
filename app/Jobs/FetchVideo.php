<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Workflow;

class FetchVideo implements ShouldQueue
{
    use Queueable;

    public int $timeout = 30;
    public int $tries = 3;
    public int $backoff = 5;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $workflowId)
    {
        // prioridad: trabajos de “video”
        $this->onQueue('videos');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $workflow = Workflow::findOrFail($this->workflowId);

        $workflow->update([
            'current_step' => 'Fetching video (simulado)',
            'progress' => 10,
        ]);

        info("[WF {$workflow->id}] FetchVideo: iniciando...");
        sleep(2); // simula “descarga”
        info("[WF {$workflow->id}] FetchVideo: listo ✅");

        $workflow->update(['progress' => 30]);
    }
}
