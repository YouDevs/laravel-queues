<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Workflow;

class FinalizeWorkflow implements ShouldQueue
{
    use Queueable;

    public int $timeout = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $workflowId)
    {
        $this->onQueue('default');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $workflow = Workflow::findOrFail($this->workflowId);

        $workflow->update([
            'current_step' => 'Done',
            'progress' => 100,
            'status' => 'completed',
        ]);

        info("[WF {$workflow->id}] FinalizeWorkflow: COMPLETADO 🎉");
    }
}
