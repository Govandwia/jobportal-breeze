<?php

namespace App\Jobs;

use App\Mail\JobAppliedMail;
use App\Models\Job;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendApplicationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $jobId;
    public $userId;

    /**
     * Create a new job instance.
     */
    public function __construct($job, $user)
    {
        $this->jobId  = $job->id;
        $this->userId = $user->id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // ambil ulang data model dari database agar aman untuk serialisasi
        $job  = Job::find($this->jobId);
        $user = User::find($this->userId);

        if (!$job || !$user) {
            return; // untuk mencegah error jika data tidak ditemukan
        }

        Mail::to($user->email)
            ->send(new JobAppliedMail($job, $user));
    }
}
