<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewApplicationNotification extends Notification
{
    use Queueable;

    public $application;

    /**
     * Create a new notification instance.
     */
    public function __construct($application)
    {
        $this->application = $application;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Lamaran Baru Masuk')
            ->line('Ada lamaran baru untuk posisi: ' . $this->application->job->title)
            ->line('Pelamar: ' . $this->application->user->name)
            ->action('Lihat Lamaran', url('/applications'))
            ->line('Harap segera ditinjau.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'job_id' => $this->application->job->id,
            'job_title' => $this->application->job->title,
            'job_company' => $this->application->job->company,
            'user_id' => $this->application->user->id,
            'user_name' => $this->application->user->name,
            'user_email' => $this->application->user->email,
            'message' => 'Lamaran baru untuk posisi ' . $this->application->job->title . ' dari ' . $this->application->user->name,
            'type' => 'new_application',
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
