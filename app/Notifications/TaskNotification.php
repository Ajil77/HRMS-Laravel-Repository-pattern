<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

    //
    public function __construct(
        public Task $task,
        public string $action // 'created', 'updated', 'deleted', or 'removed'
    ) {}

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
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->line('The introduction to the notification.')
    //         ->action('Notification Action', url('/'))
    //         ->line('Thank you for using our application!');
    // }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id' => $this->task->id,
            'title' => $this->task->title,
            'message' => $this->getMessage(),
        ];
    }

    protected function getMessage(): string
    {
        return match ($this->action) {
            'created' => "A new task '{$this->task->title}' was created. You were added.",
            'updated' => "The task '{$this->task->title}' was updated.",
            'deleted' => "The task '{$this->task->title}' was deleted.",
            'removed' => "You have been removed from the task: '{$this->task->title}'.",
            default => "task '{$this->task->title}' has an update.",
        };
    }
}
