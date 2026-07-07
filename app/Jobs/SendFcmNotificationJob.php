<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\FirebaseService;

class SendFcmNotificationJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $backoff = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $tokens, public string $title, public string $body)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        FirebaseService::sendToTokens(
            $this->tokens,
            $this->title,
            $this->body,
        );
    }
}
