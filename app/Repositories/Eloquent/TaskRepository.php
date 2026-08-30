<?php

namespace App\Repositories\Eloquent;

use App\Enum\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    public function taskWithRelations()
    {

        $user = auth()->user();

        $query = Task::with(['taskUsers', 'project', 'taskMembers']);

        if ($user->hasRole('employee')) {
            $query->whereHas('taskMembers', function ($subQuery) use ($user) {
                $subQuery->where('user_id', $user->id);
            });
        }

        $allTasks = $query->get();

        $pendingTasks = $allTasks->filter(function ($task) {
            return $task->status === TaskStatus::PENDING;
        });
        $onHoldTasks = $allTasks->filter(function ($task) {
            return $task->status === TaskStatus::ONHOLD;
        });
        $inProgressTasks = $allTasks->filter(function ($task) {
            return $task->status === TaskStatus::INPROGRESS;
        });
        $completedTasks = $allTasks->filter(function ($task) {
            return $task->status === TaskStatus::COMPLETED;
        });

        return [

            'total_tasks' => $allTasks,
            'pending_tasks' => $pendingTasks->count(),
            'onHold_Tasks' => $onHoldTasks->count(),
            'inprogress_tasks' => $inProgressTasks->count(),
            'completed_tasks' => $completedTasks->count(),

        ];

    }

    public function projects()
    {

        $user = auth()->user();

        return Project::projectActive()->get();

    }

    public function projectMemberDetails(int $projectId)
    {
        return Project::with('projectMembers')->findOrFail($projectId);
    }

    public function storeTask(array $data): Task
    {
        $task = Task::create($this->mapTaskData($data));

        $this->syncTaskRelationships($task, $data);

        return $task;
    }

    public function updateTask(Task $task, array $data)
    {
        $task->update($this->mapTaskData($data));

        $taskChanges = $this->syncTaskRelationships($task, $data);

        return [
            'task' => $task,
            'changes' => $taskChanges,
        ];
    }

    private function mapTaskData(array $data): array
    {
        return [
            'title' => $data['title'],
            'project_id' => $data['project_id'],
            'due_date' => $data['due_date'],
            'status' => $data['status'],
            'priority' => $data['priority'],
            'description' => $data['description'],
            'file_name' => $data['file_name'] ?? null,
            'user_id' => auth()->id(),
        ];
    }

    private function syncTaskRelationships(Task $task, array $data)
    {
        $changes = $task->taskMembers()->sync($data['members'] ?? []);

        $task->taskUsers()->sync([auth()->id()]);

        return $changes;
    }

    public function getEmployeesTaskNotification(Task $task, int $currentUserId)
    {
        return $task->taskMembers()
            ->where('users.id', '!=', $currentUserId)
            ->get();
    }

    public function destroyTask(Task $task)
    {

        return $task->delete();
    }

    public function getProjectWithCategorizedTasks(int $id)
    {

        return Project::with([
            'projectMembers',
            'tasks' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
        ])->findOrFail($id);
    }

    public function updateStatus(int $taskId, string $status)
    {

        $task = Task::findOrFail($taskId);

        $task->update(['status' => $status]);

        $task->load('taskMembers');

        return $task;
    }

    //   public function storeTask(array $data)
    //     {
    //         $task = Task::create([
    //             'title' => $data['title'],
    //             'project_id' => $data['project_id'],
    //             'due_date' => $data['due_date'],
    //             'status' => $data['status'],
    //             'priority' => $data['priority'],
    //             'description' => $data['description'],
    //             'file_name' => $data['file_name'],
    //             'user_id' => auth()->id(),
    //         ]);
    //         $task->taskMembers()->sync($data['members'] ?? []);
    //         $task->taskUsers()->sync([auth()->id()] ?? []);

    //         return $task;

    //     }

    //     public function updateTask(Task $task, array $data)
    //     {
    //         $task->update([
    //             'title' => $data['title'],
    //             'project_id' => $data['project_id'],
    //             'due_date' => $data['due_date'],
    //             'status' => $data['status'],
    //             'priority' => $data['priority'],
    //             'description' => $data['description'],
    //             'file_name' => $data['file_name'],
    //             'user_id' => auth()->id(),
    //         ]);
    //         $taskChanges = $task->taskMembers()->sync($data['members'] ?? []);

    //         $task->taskUsers()->sync([auth()->id()] ?? []);

    //         return [
    //             'task' => $task,
    //             'changes' => $taskChanges,
    //         ];

    //     }
}
