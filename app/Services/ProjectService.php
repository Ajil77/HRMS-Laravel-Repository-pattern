<?php

namespace App\Services;

use App\Enum\StatusData;
use App\Models\Project;
use App\Notifications\ProjectNotification;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Auth;
use Illuminate\Support\Facades\Notification;

class ProjectService
{
    /**
     * Create a new class instance.
     */
    protected $projectRepo;

    protected FileService $fileService;

    public function __construct(ProjectRepositoryInterface $projectRepo, FileService $fileService)
    {
        //
        $this->projectRepo = $projectRepo;
        $this->fileService = $fileService;
    }

    public function getProjectData()
    {
        return $this->projectRepo->projects();
    }

    // client details
    public function getClientData()
    {
        return $this->projectRepo->clients();
    }

    // team lead details
    public function getLeadData()
    {
        return $this->projectRepo->getTeamLeads();
    }
    // manager details

    public function getManagerData()
    {
        return $this->projectRepo->getProjectMangers();
    }

    // members data
    public function getMemberData()
    {
        return $this->projectRepo->getProjectMembers();
    }

    public function storeProjectData(array $data, $logoFile = null, $projectFile = null)
    {
        $data['logos'] = $this->fileService->upload($logoFile, 'logos');
        $data['projectFiles'] = $this->fileService->upload($projectFile, 'projectFiles');

        // Fallback for status
        $data['status'] = $data['status'] ?? (class_exists(StatusData::class) ? StatusData::Active->value : 'active');

        $project = $this->projectRepo->storeProject($data);

        // Send out notifications for active projects
        if ($data['status'] === 'active') {
            $currentUserId = Auth::id();
            $employees = $this->projectRepo->getEmployeesProjectNotification($project, $currentUserId);

            if ($employees && $employees->isNotEmpty()) {
                Notification::send($employees, new ProjectNotification($project, 'created'));
            }
        }

        return $project;
    }

    public function updateProjectData(Project $project, array $data, $logoFile = null, $projectFile = null)
    {
        if ($logoFile) {
            $data['logos'] = $this->fileService->upload($logoFile, 'logos');
        }
        if ($projectFile) {
            $data['projectFiles'] = $this->fileService->upload($projectFile, 'projectFiles');
        }

        if (! isset($data['status']) || blank($data['status'])) {
            $data['status'] = class_exists(StatusData::class) ? StatusData::Active->value : 'active';
        }

        $result = $this->projectRepo->updateProject($project, $data);

        // Force ensure we are working with a clean Eloquent Model instance
        $projectInstance = $result['project'] instanceof Project ? $result['project'] : $project;

        // Standardize status check to string or enum value
        $statusValue = is_object($projectInstance->status) ? $projectInstance->status->value : $projectInstance->status;

        if (strtolower($statusValue) === 'active') {
            $currentUserId = Auth::id();

            $removedUsers = collect($result['removed_users'] ?? [])->where('id', '!=', $currentUserId);
            if ($removedUsers->isNotEmpty()) {
                Notification::send($removedUsers, new ProjectNotification($projectInstance, 'removed'));
            }

            $addedUsers = collect($result['added_users'] ?? [])->where('id', '!=', $currentUserId);
            if ($addedUsers->isNotEmpty()) {
                Notification::send($addedUsers, new ProjectNotification($projectInstance, 'created'));
            }
            $addedUserIds = $addedUsers->pluck('id')->toArray();

            $allCurrentEmployees = collect($this->projectRepo->getEmployeesProjectNotification($projectInstance, $currentUserId));

            // Filter out the users who were just added
            $updatedUsers = $allCurrentEmployees->filter(function ($employee) use ($addedUserIds) {
                return ! in_array($employee->id, $addedUserIds);
            });

            if ($updatedUsers->isNotEmpty()) {
                Notification::send($updatedUsers, new ProjectNotification($projectInstance, 'updated'));
            }
        }

        return $projectInstance;
    }

    public function destroyProjectData($project)
    {
        $user = auth()->user();
        $status = $project->status;
        $employees = collect();

        $statusValue = is_object($status) ? $status->value : $status;

        if (strtolower($statusValue) === 'active' && $user) {
            $employees = $this->projectRepo->getEmployeesProjectNotification($project, $user->id);
        }

        if ($employees->isNotEmpty()) {
            Notification::send($employees, new ProjectNotification($project, 'deleted'));
        }

        $isDeleted = $this->projectRepo->destroyProject($project);

        return $isDeleted;
    }
}
