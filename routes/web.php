<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Bus;

Route::get('/', function () {

    // cuando esta cadena sea despachada, el job SyncToAmazon correrá primero y después el closure será invocado lo que despachará el batch.
    // Imagina todos los posibles workflows que podemos ejecutar con este setup.
    Bus::chain([
        new \App\Jobs\SyncToAmazon(),
        function () {
            Bus::batch([
                [...]
            ])->dispatch();
        }
    ])->dispatch();

    // $batch = [
    //     // Workers ejecutarán ambas cadenas en paralelo:
    //     [
    //         // Por dentro de la cadena: los jobs corren en secuencia.
    //         new \App\Jobs\SyncToAmazon(),
    //         new \App\Jobs\SyncToShopify(),
    //         new \App\Jobs\SyncToMercadoLibre(),
    //         new \App\Jobs\SyncToInternalCatalog(),
    //     ],
    //     [
    //         new App\Jobs\FinalizeOrder(),
    //         new App\Jobs\SendWelcomeEmail(),
    //     ]
    // ];

    // Bus::batch($batch)
    //     ->allowFailures()
    //     // estos tres métodos pueden ser usados tanto en chains como batch (catch, onQueue y connection)
    //     ->catch( ($batch, $e)  => {
    //         // código invocado si cualquier job dropea (falla) en el batch o chain
    //     })
    //     ->then(($batch) => {
    //         // explicar para qué...
    //     })
    //     ->finally(($batch) => {
    //          // Explicar para qué...
    //     })
    //     ->onQueue('sync_stock') // explicar para qué...
    //     ->connection('database') // explicar para qué (sobre todo porqué en sí, ya estamos trabajando con la driver database ¿Qué necesidad entonces?)
    //     ->dispatch();


    return view('welcome');

});
