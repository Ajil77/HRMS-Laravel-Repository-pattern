<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class HolidayDeleted extends Notification
{
    use Queueable;

    // Change to public or protected array variable
    protected array $holidayData;

    /**
     * Create a new notification instance.
     * Accept the plain array instead of a Model object
     */
    public function __construct(array $holidayData)
    {
        $this->holidayData = $holidayData;
    }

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
        // Read directly from the array keys
        return [
            'holiday_id' => $this->holidayData['id'] ?? null,
            'title' => $this->holidayData['title'] ?? 'N/A',
            'start_date' => $this->holidayData['holiday_date'] ?? null,
            'message' => "An official holiday '".($this->holidayData['title'] ?? '')."' has been cancelled.",
        ];
    }
}
