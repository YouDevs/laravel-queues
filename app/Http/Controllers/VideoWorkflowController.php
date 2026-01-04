<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\FetchVideo;
use App\Jobs\FinalizeWorkflow;
use App\Jobs\SendTranscriptionToAi;
use App\Jobs\TranscribeVideo;
use App\Models\Workflow;
use Illuminate\Support\Facades\Bus;

class VideoWorkflowController extends Controller
{
    public function create()
    {
        return view('video');
    }

    public function store(Request $request)
    {
        // Creamos el “ticket” del workflow
        $workflow = Workflow::create([
            'status' => 'processing',
            'progress' => 0,
            'current_step' => 'Queued',
        ]);

        // Chain: secuencia estricta
        Bus::chain([
            new FetchVideo($workflow->id),
            new TranscribeVideo($workflow->id),
            new SendTranscriptionToAi($workflow->id),
            new FinalizeWorkflow($workflow->id),
        ])->dispatch();

        return redirect()
            ->route('video.create')
            ->with('workflow_id', $workflow->id)
            ->with('success', 'Video recibido ✅ Procesando en segundo plano...');
    }

    public function status(Workflow $workflow)
    {
        return response()->json([
            'id' => $workflow->id,
            'status' => $workflow->status,
            'progress' => $workflow->progress,
            'current_step' => $workflow->current_step,
            'result' => $workflow->result,
        ]);
    }
}
