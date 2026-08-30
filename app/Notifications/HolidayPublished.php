<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class HolidayPublished extends Notification
{
    use Queueable;

    protected $holiday;

    /**
     * Create a new notification instance.
     */
    public function __construct($holiday)
    {

        $this->holiday = $holiday;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'holiday_id' => $this->holiday->id,
            'title' => $this->holiday->title,
            'start_date' => $this->holiday->holiday_date,
            'message' => "An official holiday '{$this->holiday->title}' has been scheduled.",
        ];
    }
}
