<?php

namespace App\Notifications;

use App\Channels\MNotifySmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GenericNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $subjectLine,
        public string $messageBody
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail', MNotifySmsChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
     public function toMail($notifiable)
    {
        return (new \App\Mail\GenericNotificationMail($this->subjectLine, $this->messageBody))
            ->to($notifiable->email);
    }

        public function toSms($notifiable): string
    {
        return $this->messageBody;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
