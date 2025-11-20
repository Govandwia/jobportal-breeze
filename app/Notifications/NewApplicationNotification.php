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
     *
     * @param \App\Models\Application $application
     */
    public function __construct($application)
    {
        $this->application = $application;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $jobTitle = $this->application->job->title ?? '-';
        $applicant = $this->application->user->name ?? '-';
        $cvPath = $this->application->cv ?? null;
        $cvUrl = $cvPath ? asset('storage/' . $cvPath) : null;

        $mail = (new MailMessage)
            ->subject('Lamaran Baru Masuk: ' . $jobTitle)
            ->greeting('Halo ' . ($notifiable->name ?? 'Admin') . ',')
            ->line('Ada lamaran baru untuk posisi: ' . $jobTitle)
            ->line('Pelamar: ' . $applicant);

        if ($cvUrl) {
            $mail->action('Unduh CV', $cvUrl)
                 ->line('Atau salin link berikut: ' . $cvUrl);
        } else {
            $mail->line('Pelamar tidak mengunggah CV atau file tidak tersedia.');
        }

        $mail->line('Silakan tinjau lamaran ini di panel admin.');

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        $cvPath = $this->application->cv ?? null;
        return [
            'application_id' => $this->application->id,
            'job_id' => $this->application->job_id,
            'job' => $this->application->job->title ?? null,
            'user' => $this->application->user->name ?? null,
            'cv' => $cvPath,
            'cv_url' => $cvPath ? asset('storage/' . $cvPath) : null,
        ];
    }
}
