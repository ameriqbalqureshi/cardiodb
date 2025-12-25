<?php

namespace App\Notifications;

use App\Models\AdminBroadcast;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminBroadcastNotification extends Notification
{
    use Queueable;

    public $broadcast;

    /**
     * Create a new notification instance.
     */
    public function __construct(AdminBroadcast $broadcast)
    {
        $this->broadcast = $broadcast;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->broadcast->subject)
            ->greeting('Hello ' . ($notifiable->name) . '!')
            ->line(new \Illuminate\Support\HtmlString($this->broadcast->message))
            ->line('This is a message from the ' . config('app.name') . ' administration team.');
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
