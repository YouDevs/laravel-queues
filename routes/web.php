<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    // $job = new \App\Jobs\SendWelcomeEmail();
    // $job->handle();

    \App\Jobs\SendWelcomeEmail::dispatch();//->delay(5); // 100 / 60 = 0.6 seg entre llamadas.

    return view('welcome');

});
