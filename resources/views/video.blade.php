<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Proyecto - Workflow</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 720px; margin: 40px auto; padding: 0 16px; }
        .card { border: 1px solid #ddd; border-radius: 12px; padding: 16px; margin-top: 16px; }
        .success { background: #e8fff1; border: 1px solid #b7f5cf; padding: 10px; border-radius: 10px; }
        .progress { height: 14px; background: #eee; border-radius: 999px; overflow: hidden; }
        .bar { height: 14px; width: 0%; background: #111; transition: width .3s ease; }
        .muted { color: #666; }
        button { padding: 10px 14px; border-radius: 10px; border: 0; background: #111; color: #fff; cursor: pointer; }
        button:disabled { opacity: .6; cursor: not-allowed; }
    </style>
</head>
<body>

<h1>Mini Proyecto: Procesamiento de “Video” (simulado)</h1>
<p class="muted">Esto dispara una chain de jobs y verás el progreso en tiempo real con polling.</p>

@if (session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div class="card">
    <form method="POST" action="{{ route('video.store') }}">
        @csrf
        <button type="submit" id="startBtn">Procesar video</button>
    </form>
</div>

<div class="card" id="statusCard" style="display:none;">
    <h3>Estado del workflow</h3>
    <p><strong>ID:</strong> <span id="wfId"></span></p>
    <p><strong>Status:</strong> <span id="wfStatus"></span></p>
    <p><strong>Paso actual:</strong> <span id="wfStep"></span></p>

    <div class="progress" aria-label="Progreso">
        <div class="bar" id="wfBar"></div>
    </div>
    <p class="muted"><span id="wfProgress">0</span>%</p>

    <div id="wfResult" style="display:none;">
        <h4>Resultado</h4>
        <pre style="white-space: pre-wrap; background:#f6f6f6; padding:12px; border-radius:10px;"></pre>
    </div>
</div>

<script>
    const workflowId = @json(session('workflow_id'));

    const statusCard = document.getElementById('statusCard');
    const wfIdEl = document.getElementById('wfId');
    const wfStatusEl = document.getElementById('wfStatus');
    const wfStepEl = document.getElementById('wfStep');
    const wfBarEl = document.getElementById('wfBar');
    const wfProgressEl = document.getElementById('wfProgress');
    const wfResultWrap = document.getElementById('wfResult');
    const wfResultPre = wfResultWrap.querySelector('pre');

    let pollTimer = null;

    function toast(message) {
        alert(message); // simple y efectivo para el curso básico
    }

    async function pollStatus(id) {
        try {
            const res = await fetch(`/video/status/${id}`, { headers: { 'Accept': 'application/json' }});
            if (!res.ok) return;

            const data = await res.json();

            statusCard.style.display = 'block';
            wfIdEl.textContent = data.id;
            wfStatusEl.textContent = data.status;
            wfStepEl.textContent = data.current_step ?? '-';
            wfProgressEl.textContent = data.progress ?? 0;
            wfBarEl.style.width = `${data.progress ?? 0}%`;

            if (data.status === 'completed') {
                clearInterval(pollTimer);
                pollTimer = null;

                if (data.result) {
                    wfResultWrap.style.display = 'block';
                    wfResultPre.textContent = data.result;
                }

                toast('✅ Workflow completado');
            }

            if (data.status === 'failed') {
                clearInterval(pollTimer);
                pollTimer = null;
                toast('❌ Workflow falló (revisa logs)');
            }
        } catch (e) {
            // silencioso para demo
        }
    }

    if (workflowId) {
        // arranca polling cada 1 segundo
        pollStatus(workflowId);
        pollTimer = setInterval(() => pollStatus(workflowId), 1000);
    }
</script>

</body>
</html>