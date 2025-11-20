<?php

namespace App\Jobs;

use App\Mail\ApplicationStatusMail;
use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendStatusEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $applicationId;
    public $status;
    public $tries = 3;
    public $timeout = 30;

    /**
     * Create a new job instance.
     */
    public function __construct(Application $application, $status)
    {
        $this->applicationId = $application->id;
        $this->status = $status;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $application = Application::with(['user', 'job'])->find($this->applicationId);

            if (!$application) {
                Log::error('Application not found for status email', ['application_id' => $this->applicationId]);
                return;
            }

            Mail::to($application->user->email)->send(new ApplicationStatusMail($application, $this->status));
            
            Log::info('Status email sent successfully', [
                'application_id' => $this->applicationId,
                'status' => $this->status,
                'user_email' => $application->user->email
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send status email', [
                'application_id' => $this->applicationId,
                'status' => $this->status,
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
        Log::error('SendStatusEmailJob failed permanently', [
            'application_id' => $this->applicationId,
            'status' => $this->status,
            'error' => $exception->getMessage()
        ]);
    }
}