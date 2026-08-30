<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Notifications\Notification;

class ProjectNotification extends Notification
{
    /**
     * Create a new notification instance using promoted properties.
     */
    public function __construct(
        public Project $project,
        public string $action // 'created', 'updated', 'deleted', or 'removed'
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
            'id' => $this->project->id,
            'title' => $this->project->project_name,
            'message' => $this->getMessage(),
        ];
    }

    /**
     * Determine the notification message based on the action.
     */
    protected function getMessage(): string
    {
        return match ($this->action) {
            'created' => "A new project '{$this->project->project_name}' was created. You were added.",
            'updated' => "The project '{$this->project->project_name}' was updated.",
            'deleted' => "The project '{$this->project->project_name}' was deleted.",
            'removed' => "You have been removed from the project: '{$this->project->project_name}'.",
            default => "Project '{$this->project->project_name}' has an update.",
        };
    }
}
