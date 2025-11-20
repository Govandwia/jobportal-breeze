<?php

namespace App\Jobs;

use App\Mail\JobAppliedMail;
use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendApplicationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $applicationId;

    /**
     * Create a new job instance.
     *
     * @param int|object $applicationIdOrModel Application model or its id
     */
    public function __construct($applicationIdOrModel)
    {
        $this->applicationId = is_object($applicationIdOrModel)
            ? $applicationIdOrModel->id
            : (int) $applicationIdOrModel;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // ambil ulang Application lengkap (dengan relasi)
        $application = Application::with(['user', 'job'])->find($this->applicationId);

        if (!$application) {
            return; // data hilang -> hentikan
        }

        try {
            Mail::to($application->user->email)
                ->send(new JobAppliedMail($application));
        } catch (\Throwable $e) {
            \Log::error('SendApplicationEmailJob error: '.$e->getMessage(), [
                'application_id' => $this->applicationId
            ]);
        }
    }
}
