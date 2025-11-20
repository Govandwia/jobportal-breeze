<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobAppliedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $job;
    public $user;
    public $application;

    public function __construct($job, $user, $application = null)
    {
        $this->job = $job;
        $this->user = $user;
        $this->application = $application;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Lamaran - ' . $this->job->title
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.job_applied',
            with: [
                'job'  => $this->job,
                'user' => $this->user,
                'application' => $this->application,
            ],
        );
    }
}
