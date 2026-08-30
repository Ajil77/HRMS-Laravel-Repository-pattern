<?php

namespace App\Services;

use App\Enum\TaskStatus;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskCreated;
use App\Notifications\TaskNotification;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Auth;
use Crypt;
use Illuminate\Support\Facades\Notification;

class TaskService
{
    /**
     * Create a new class instance.
     */
    protected $taskRepo;

    protected FileService $fileService;

    public function __construct(TaskRepositoryInterface $taskRepo, FileService $fileService)
    {
        //
        $this->taskRepo = $taskRepo;
        $this->fileService = $fileService;
    }

    public function taskRelationData()
    {
        return $this->taskRepo->taskWithRelations();
    }

    public function projectData()
    {
        return $this->taskRepo->projects();
    }

    public function projectMemberData($projectId)
    {
        return $this->taskRepo->projectMemberDetails($projectId);
    }

    public function storeTaskData(array $data, $taskFiles = null)
    {
        if ($taskFiles === null && isset($data['file_name'])) {
            $files = $data['file_name'];
            $taskFiles = is_array($files) ? $files : ($files ? [$files] : []);
        }
        // Safe, clean multi-upload strategy
        $data['file_name'] = $this->fileService->uploadMultiple($taskFiles, 'taskdocument');
        $task = $this->taskRepo->storeTask($data);

        $currentUserId = Auth::id();

        $employees = $this->taskRepo->getEmployeesTaskNotification($task, $currentUserId);

        if ($employees->isNotEmpty()) {
            Notification::send($employees, new TaskNotification($task, 'created'));
        }

        return $task;
    }

    public function updateTaskData(Task $task, array $data, $taskFiles = null)
    {
        if ($taskFiles === null && isset($data['file_name'])) {
            $files = $data['file_name'];
            $taskFiles = is_array($files) ? $files : ($files ? [$files] : []);
        }
        // Automatically purges old comma-separated files if fresh files are provided
        $data['file_name'] = $this->fileService->uploadMultiple($taskFiles, 'taskFile', $task->file_name);

        $repoResult = $this->taskRepo->updateTask($task, $data);
        $taskChanges = $repoResult['changes'] ?? [];
        $currentUserId = Auth::id();

        // Current employees currently assigned to the task
        $Taskemployees = $this->taskRepo->getEmployeesTaskNotification($task, $currentUserId);
        if ($Taskemployees->isNotEmpty()) {
            Notification::send($Taskemployees, new TaskNotification($task, 'updated'));
        }

        // removed employees from current task
        $removedEmployeeIds = collect($taskChanges['detached'] ?? [])->unique();
        if ($removedEmployeeIds->isNotEmpty()) {
            $removedUsers = User::whereIn('id', $removedEmployeeIds)->get();
            if ($removedUsers->isNotEmpty()) {
                Notification::send($removedUsers, new TaskNotification($task, 'removed'));
            }
        }

        // Newly added employees to the tasks
        $addedUserId = collect($taskChanges['attached'] ?? [])->unique();
        if ($addedUserId->isNotEmpty()) {
            $addedUsers = User::whereIn('id', $addedUserId)->get();
            if ($addedUsers->isNotEmpty()) {
                Notification::send($addedUsers, new TaskCreated($task, 'created'));
            }
        }

    }

    public function destroyTaskData($task)
    {
        $user = auth()->user();
        $employees = $this->taskRepo->getEmployeesTaskNotification($task, $user->id);
        if ($employees->isNotEmpty()) {
            Notification::send($employees, new TaskNotification($task, 'deleted'));
        }

        return $this->taskRepo->destroyTask($task);
    }

    public function getTaskboardData(string $encryptedId): array
    {
        // 1. Decrypt the ID safely
        $projectId = Crypt::decrypt($encryptedId);

        // 2. Fetch eager-loaded database rows via repository
        $project = $this->taskRepo->getProjectWithCategorizedTasks((int) $projectId);

        // 3. Group tasks using collections and Enum values
        return [
            'projects' => $project,
            'pending' => $project->tasks->where('status', TaskStatus::PENDING->value),
            'onhold' => $project->tasks->where('status', TaskStatus::ONHOLD->value),
            'inprogress' => $project->tasks->where('status', TaskStatus::INPROGRESS->value),
            'completed' => $project->tasks->where('status', TaskStatus::COMPLETED->value),
            'members' => $project->projectMembers,
        ];
    }

    public function updateTaskStatus(int $taskId, string $status)
    {

        $task = $this->taskRepo->updateStatus($taskId, $status);

        return $task;
    }
}
