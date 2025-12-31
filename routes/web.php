<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    // \App\Jobs\FinalizeOrder::dispatch()->onQueue('orders');

    // foreach(range(1, 100) as $i){
        \App\Jobs\SendWelcomeEmail::dispatch();
    // }


    return view('welcome');

});
