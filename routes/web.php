<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Bus;

Route::get('/', function () {

    $batch = [
        new \App\Jobs\SyncToAmazon(),
        new \App\Jobs\SyncToShopify(),
        new \App\Jobs\SyncToMercadoLibre(),
        new \App\Jobs\SyncToInternalCatalog(),
    ];

    Bus::batch($batch)
        ->allowFailures() // Ahora si falla cualquiera de los jobs en el batch, el batch continuará ejecutando el resto de jobs sin cancelar.
        ->dispatch();


    return view('welcome');

});
