<?php

namespace App\Jobs;

use App\Mail\JobAppliedMail;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendApplicationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $jobId;
    public $userId;
    public $applicationId;
    public $tries = 3;
    public $timeout = 30;

    /**
     * Create a new job instance.
     */
    public function __construct($job, $user, $applicationId = null)
    {
        $this->jobId  = $job->id;
        $this->userId = $user->id;
        $this->applicationId = $applicationId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // ambil ulang data model dari database agar aman untuk serialisasi
            $job  = JobVacancy::find($this->jobId);
            $user = User::find($this->userId);

            if (!$job || !$user) {
                Log::error('Job or User not found', ['job_id' => $this->jobId, 'user_id' => $this->userId]);
                return;
            }

            $application = null;
            if ($this->applicationId) {
                $application = \App\Models\Application::find($this->applicationId);
            }
            
            Mail::to($user->email)->send(new JobAppliedMail($job, $user, $application));
            
            Log::info('Application email sent successfully', [
                'job_id' => $this->jobId, 
                'user_id' => $this->userId,
                'application_id' => $this->applicationId,
                'user_email' => $user->email
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send application email', [
                'job_id' => $this->jobId,
                'user_id' => $this->userId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SendApplicationEmailJob failed permanently', [
            'job_id' => $this->jobId,
            'user_id' => $this->userId,
            'error' => $exception->getMessage()
        ]);
    }
}
