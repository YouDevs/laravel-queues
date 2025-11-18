<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public $timeout = 3;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Http::timeout($this->timeout)
                ->get('https://tools-httpstatus.pickup-services.com/200?sleep=2000');

        } catch (ConnetionException $e) {
            info("Job falló por timeout como se esperaba: ". $e->geMessage());
        }
    }
}
