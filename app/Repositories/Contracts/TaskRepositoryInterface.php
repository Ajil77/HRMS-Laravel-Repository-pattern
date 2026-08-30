<?php

namespace App\Repositories\Contracts;

use App\Models\Task;

interface TaskRepositoryInterface
{
    //
    public function taskWithRelations();

    public function projects();

    //  public function taskCount();

    public function projectMemberDetails(int $projectId);

    public function storeTask(array $data);

    public function updateTask(Task $task, array $data);

    public function getEmployeesTaskNotification(Task $task, int $excludeUserId);

    public function destroyTask(Task $task);

    public function getProjectWithCategorizedTasks(int $id);

    public function updateStatus(int $taskId, string $status);
}
