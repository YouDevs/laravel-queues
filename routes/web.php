<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Bus;
use App\Http\Controllers\VideoWorkflowController;

Route::get('/', function () {
    // # 1 - Establecer la cadena
    // Bus::chain([
    //     # 3 - Agregar los jobs
    //     //NOTA: Si uno de los Jobs falla el siguiente no se ejecutará.
    //     new \App\Jobs\ProcessOrder(),
    //     new \App\Jobs\UpdateInventory(),
    //     new \App\Jobs\GenerateInvoice(),
    //     new \App\Jobs\SendOrderConfirmation(),
    //     new \App\Jobs\SyncWithERP()
    // ])->dispatch();

    return view('welcome');
});

Route::get('/video', [VideoWorkflowController::class, 'create'])->name('video.create');
Route::post('/video', [VideoWorkflowController::class, 'store'])->name('video.store');
Route::get('/video/status/{workflow}', [VideoWorkflowController::class, 'status'])->name('video.status');