<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeadNotification extends Notification
{
    use Queueable;

    protected $lead;

    /**
     * Create a new notification instance.
     */
    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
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
            ->subject('New Lead from ' . $this->lead->visitor_name)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('You have received a new inquiry from a visitor.')
            ->line('**Name:** ' . $this->lead->visitor_name)
            ->line('**Email:** ' . $this->lead->visitor_email)
            ->line('**Phone:** ' . ($this->lead->visitor_phone ?? 'Not provided'))
            ->line('**Message:**')
            ->line($this->lead->message)
            ->action('View Lead', route('leads.show', $this->lead))
            ->line('Please respond to this inquiry as soon as possible.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'lead_id' => $this->lead->id,
            'visitor_name' => $this->lead->visitor_name,
            'visitor_email' => $this->lead->visitor_email,
        ];
    }
}
