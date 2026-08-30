<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectCreated extends Notification
{
    use Queueable;

    // 1. Declare the public property so it is accessible in toArray()
    public Project $project;

    /**
     * 2. Accept the Project instance in the constructor
     */
    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database']; // or ['mail', 'database'],
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id' => $this->project->id,
            'title' => $this->project->project_name,
            'message' => "You were added to '{$this->project->project_name}' project.",
        ];
    }
}
