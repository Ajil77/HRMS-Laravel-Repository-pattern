<?php

namespace App\Notifications;

use App\Models\Holiday;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class HolidayNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance using promoted properties.
     */
    public function __construct(
        public Holiday $holiday,
        public string $action // 'created', 'updated', or 'deleted'
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'holiday_id' => $this->holiday->id,
            'title' => $this->holiday->title,
            'start_date' => $this->holiday->holiday_date,
            'message' => $this->getMessage(),
        ];
    }

    /**
     * Determine the notification message based on the action.
     */
    protected function getMessage(): string
    {
        return match ($this->action) {
            'created' => "A new holiday '{$this->holiday->title}' was created.",
            'updated' => "The holiday '{$this->holiday->title}' was updated.",
            'deleted' => "The holiday '{$this->holiday->title}' was deleted.",
            default => "Holiday '{$this->holiday->title}' has an update.",
        };
    }
}
