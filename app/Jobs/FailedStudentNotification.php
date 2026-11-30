<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FailedStudentNotification implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $backoff = 10;
    public function handle(): void
    {
        logger()->info('Student notification executed successfully!');
    }
    public function failed(\Throwable $exception): void
    {
        logger()->error('Student notification job failed permanently.', [
            'error' => $exception->getMessage(),
        ]);
    }
}
