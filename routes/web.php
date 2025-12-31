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
        ->allowFailures()
        ->dispatch();


    return view('welcome');

});
