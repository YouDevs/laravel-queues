<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Workflow;
use Illuminate\Queue\Middleware\ThrottlesExceptions;

class SendTranscriptionToAi implements ShouldQueue
{
    use Queueable;

    public int $timeout = 30;
    public int $tries = 5;
    public int $backoff = 5;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $workflowId)
    {
        $this->onQueue('ai_requests');
    }

    public function middleware(): array
    {
        // si este job “revienta” muchas veces, se enfría 60s
        return [new ThrottlesExceptions(3, 60)];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $workflow = Workflow::findOrFail($this->workflowId);

        $workflow->update([
            'current_step' => 'Sending transcription to AI (simulado)',
            'progress' => 80,
        ]);

        info("[WF {$workflow->id}] SendTranscriptionToAi: iniciando... (attempt {$this->attempts()})");

        sleep(2); // simula llamada a API

        // 🔥 Para DEMO: provoca fallo solo en el primer intento (opcional)
        // Así muestras attempts + retries + throttling sin romper el flujo para siempre.
        if ($this->attempts() === 1) {
            info("[WF {$workflow->id}] SendTranscriptionToAi: simulando fallo ❌");
            throw new \Exception('AI provider temporarily unavailable');
        }

        info("[WF {$workflow->id}] SendTranscriptionToAi: respuesta recibida ✅");

        $workflow->update([
            'progress' => 95,
            'result' => '✅ Resultado simulado: resumen + bullets + acción sugerida',
        ]);
    }
}
