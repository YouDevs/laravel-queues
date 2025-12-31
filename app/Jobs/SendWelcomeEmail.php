<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DateTime;
use Exception;
use Illuminate\Queue\Middleware\ThrottlesExceptions;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public $timeout = 3;
    // public $tries = 5;
    // public $backoff = 5;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    public function middleware(): array
    {
        return [
            new ThrottlesExceptions(
                5, // excepciones seguidas...
                20 // enfriamiento 20s
            )
        ];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        info(
            'Job ID: ' . optional($this->job)->getJobId()
            . ' | Intento #: ' . $this->job->attempts()
        );

        try {
            Http::timeout($this->timeout)
                ->get('https://tools-httpstatus.pickup-services.com/500?sleep=1000')
                ->throw();

        } catch (ConnetionException $e) {
            info('❌ Excepción del proveedor: ' . $e->getMessage());
            throw $e;
        }
    }

    public function retryUntil(): DateTime
    {
        return now()->addMinutes(2);
    }

    // public function backoff(): array
    // {
    //     return [1, 5, 10];
    // }

    public function failed(Exception $exception): void
    {
        Log::error('❌ FAILED definitivo: ' . $exception->getMessage());
    }

}
