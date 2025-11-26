<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use DateTime;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public $timeout = 2;
    public $tries = 10;
    // public $backoff = 5;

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
                ->get('https://tools-httpstatus.pickup-services.com/200?sleep=3000');

        } catch (ConnetionException $e) {
            info("Job falló por timeout como se esperaba: ". $e->geMessage());
        }
    }

    public function backoff(): array
    {
        return [1, 5, 10];
    }

    // public function retryUntil(): DateTime
    // {
    //     info("Reintentando....");
    //     return now()->addMinute();
    // }

}
