<?php

use Illuminate\Support\Facades\Route;
# 2 - LLamar a la Facade
use Illuminate\Support\Facades\Bus;

Route::get('/', function () {
    # 1 - Establecer la cadena
    Bus::chain([
        # 3 - Agregar los jobs
        //NOTA: Si uno de los Jobs falla el siguiente no se ejecutará.
        new \App\Jobs\ProcessOrder(),
        new \App\Jobs\UpdateInventory(),
        new \App\Jobs\GenerateInvoice(),
        new \App\Jobs\SendOrderConfirmation(),
        new \App\Jobs\SyncWithERP()
    ])->dispatch();


    return view('welcome');
});
