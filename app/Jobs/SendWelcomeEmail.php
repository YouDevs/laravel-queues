<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DateTime;
use Exception;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public $timeout = 3;
    public $tries = 5;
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
            $response = Http::timeout($this->timeout)
                ->get('https://tools-httpstatus.pickup-services.com/429?sleep=1000');

            if ($response->status() === 429) {
                info('API respondió 429 (rate limit). Release en 10 segundos...');
                $this->release(10);
                return;
            }

        } catch (ConnetionException $e) {
            info("Job falló por timeout como se esperaba: ". $e->geMessage());
        }
    }

    public function backoff(): array
    {
        return [1, 5, 10];
    }

    public function failed(Exception $exception): void
    {
        Log::error('SendWelcomeEmail falló definitivamente: '. $exception->getMessage());
    }

}
