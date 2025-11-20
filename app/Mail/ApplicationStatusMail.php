<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Application;

class ApplicationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $status;
    public Application $application;

    /**
     * Create a new message instance.
     *
     * @param  string  $status
     * @param  \App\Models\Application  $application
     */
    public function __construct(string $status, Application $application)
    {
        $this->status = $status;
        $this->application = $application;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Status Lamaran: ' . ucfirst($this->status)
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application_status',
            with: [
                'status' => $this->status,
                'application' => $this->application,
                'job' => $this->application->job,
                'user' => $this->application->user,
            ]
        );
    }
}
