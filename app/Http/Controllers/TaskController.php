<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    //
    use AuthorizesRequests;

    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index()
    {
        $this->authorize('viewAny', Task::class);

        $projects = $this->taskService->projectData();
        [
            'total_tasks' => $taskDetails,
            'pending_tasks' => $pendingTaskCounts,
            'onHold_Tasks' => $onHoldTaskCounts,
            'inprogress_tasks' => $inProgressTaskCounts,
            'completed_tasks' => $completedTaskCounts,
        ] = $this->taskService->taskRelationData();

        return view('Projects.task-management', compact('projects', 'taskDetails', 'pendingTaskCounts', 'onHoldTaskCounts', 'inProgressTaskCounts', 'completedTaskCounts'));
    }

    public function getMembers($projectId)
    {
        $project = $this->taskService->projectMemberData($projectId);

        return response()->json($project->projectMembers);
    }

    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', Task::class);
        // $files = $request->file('file_name');
        // $fileArray = is_array($files) ? $files : ($files ? [$files] : []);
        $this->taskService->storeTaskData($request->validated());

        return to_route('tasks.index')->with('success', 'task created successfully');
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        $this->taskService->updateTaskData($task, $request->validated());

        return redirect()->back()->with('success', 'task updated successfully');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $this->taskService->destroyTaskData($task);

        return redirect()->back()->with('success', 'task data deleted successfully');
    }

    public function editStatus($id)
    {

        $data = $this->taskService->getTaskboardData($id);

        return view('Projects.task-board', $data);
    }

    public function updateStatus(UpdateTaskStatusRequest $request)
    {
        $this->taskService->updateTaskStatus(
            (int) $request->task_id,
            $request->status
        );

        return response()->json([
            'message' => 'Status updated successfully',
        ]);
    }
}
