<?php

namespace App\Jobs;

use App\Mail\StudentWelcomeMail;
use App\Models\Student;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendStudentNotification implements ShouldQueue
{
    use Queueable;
    public int $studentId;
    public int $tries = 3;
    public array $backoff = [10, 30, 60];
    public function __construct(int $studentId)
    {
        $this->studentId = $studentId;
    }
    public function handle(): void
    {
        $student = Student::find($this->studentId);
        if (!$student) {
            Log::warning("Student not found for welcome email: {$this->studentId}");
            return;
        }
        if ($student->welcome_email_sent_at !== null) {
            Log::info("Welcome email already sent for student ID: {$this->studentId}");
            return;
        }
        Mail::to($student->email)->send(
            new StudentWelcomeMail($student->name)
        );
        $student->update([
            'welcome_email_sent_at' => now(),
        ]);
        Log::info("Welcome email sent for student ID: {$this->studentId}");
    }
    public function failed(?Throwable $exception): void
    {
        Log::error('Welcome email job failed', [
            'student_id' => $this->studentId,
            'error' => $exception?->getMessage(),
        ]);
    }
}
