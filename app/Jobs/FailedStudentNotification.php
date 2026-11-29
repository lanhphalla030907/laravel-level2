<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FailedStudentNotification implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        logger()->info('Student notification executed successfully!');
    }
}
