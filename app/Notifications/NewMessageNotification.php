<?php

namespace App\Notifications;

use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $message;
    public $sender;

    /**
     * Create a new notification instance.
     */
    public function __construct(Message $message, User $sender)
    {
        $this->message = $message;
        $this->sender = $sender;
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
        $senderName = $this->sender->profile->full_name ?? $this->sender->name;
        $messagePreview = strlen($this->message->message) > 100 
            ? substr($this->message->message, 0, 100) . '...' 
            : $this->message->message;

        return (new MailMessage)
            ->subject('New Message from ' . $senderName)
            ->greeting('Hello ' . ($notifiable->profile->full_name ?? $notifiable->name) . '!')
            ->line('You have received a new message from **' . $senderName . '**:')
            ->line('"' . $messagePreview . '"')
            ->action('Read Message', route('messages.show', $this->sender->id))
            ->line('Thank you for using ' . config('app.name') . '!');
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
