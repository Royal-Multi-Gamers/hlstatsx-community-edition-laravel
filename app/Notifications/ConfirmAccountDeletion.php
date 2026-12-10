<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConfirmAccountDeletion extends Notification
{
    public function __construct(private readonly string $url)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Confirm the deletion of your account'))
            ->line(__('You asked to delete your account and all your statistics on every server.'))
            ->action(__('Delete my account'), $this->url)
            ->line(__('This link expires in 60 minutes. If you did not ask for this, ignore this e-mail.'));
    }
}
