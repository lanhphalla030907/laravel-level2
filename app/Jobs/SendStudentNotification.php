<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendStudentNotification implements ShouldQueue
{
    use Queueable;

    public int $studentId;

    public function __construct(int $studentId)
    {
        $this->studentId = $studentId;
    }

    public function handle(): void
    {
        Log::info("Student notification job executed for student ID: {$this->studentId}");
    }
}