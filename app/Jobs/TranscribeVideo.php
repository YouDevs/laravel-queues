<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Workflow;

class TranscribeVideo implements ShouldQueue
{
    use Queueable;

    public int $timeout = 60;
    public int $tries = 3;
    public int $backoff = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $workflowId)
    {
        $this->onQueue('transcriptions');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $workflow = Workflow::findOrFail($this->workflowId);

        $workflow->update([
            'current_step' => 'Transcribing (simulado)',
            'progress' => 40,
        ]);

        info("[WF {$workflow->id}] TranscribeVideo: iniciando...");
        sleep(3); // simula “transcripción”
        info("[WF {$workflow->id}] TranscribeVideo: listo ✅");

        $workflow->update(['progress' => 70]);
    }
}
