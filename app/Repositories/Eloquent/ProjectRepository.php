<?php

namespace App\Repositories\Eloquent;

use App\Enum\PriorityData;
use App\Enum\StatusData;
use App\Models\Project;
use App\Models\User;
use App\Repositories\Contracts\ProjectRepositoryInterface;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function projects()
    {
        $user = auth()->user();

        $query = Project::with(['projectMembers', 'projectManagers', 'projectTls', 'projectClients']);

        if ($user->hasRole('employee')) {
            $query->whereHas('projectMembers', function ($subQuery) use ($user) {
                $subQuery->where('user_id', $user->id);
            });
        } elseif ($user->hasRole('TL')) {
            $query->whereHas('projectTls', function ($subQuery) use ($user) {
                $subQuery->where('user_id', $user->id);
            });
        } elseif ($user->hasRole('project_manager')) {
            $query->whereHas('projectManagers', function ($subQuery) use ($user) {
                $subQuery->where('user_id', $user->id);
            });
        } elseif ($user->hasRole('Client')) {
            $query->whereHas('projectClients', function ($subQuery) use ($user) {
                $subQuery->where('user_id', $user->id);
            });
        }

        $allProjects = $query->get();

        $activeProjects = $allProjects->filter(function ($project) {

            return $project->status === StatusData::ACTIVE;
        });

        $inactiveProjects = $allProjects->filter(function ($project) {
            return $project->status !== StatusData::ACTIVE;
        });

        $highPriorityProjects = $activeProjects->filter(function ($project) {
            return $project->priority === PriorityData::HIGH;
        });

        $mediumPriorityProjects = $activeProjects->filter(function ($project) {
            return $project->priority === PriorityData::MEDIUM;
        });

        $lowPriorityProjects = $activeProjects->filter(function ($project) {
            return $project->priority === PriorityData::LOW;
        });

        return [
            'projects' => $allProjects,
            'active_count' => $activeProjects->count(),
            'inactive_count' => $inactiveProjects->count(),
            'total_projects' => $allProjects->count(),
            'high_priority' => $highPriorityProjects->count(),
            'medium_priority' => $mediumPriorityProjects->count(),
            'low_priority' => $lowPriorityProjects->count(),

        ];

    }

    public function clients()
    {
        return User::whereHas('profile', function ($q) {
            $q->active();
        })->whereHas('roles', function ($q) {
            $q->where('name', 'Client');
        })->get();
    }

    public function getTeamLeads()
    {
        return User::whereHas('profile', function ($q) {
            $q->active();
        })->whereHas('roles', function ($q) {
            $q->where('name', 'TL');
        })->get();
    }

    public function getProjectMangers()
    {
        return User::whereHas('profile', function ($q) {
            $q->active();
        })->whereHas('roles', function ($q) {
            $q->where('name', 'project_manager');
        })->get();
    }

    public function getProjectMembers()
    {
        return User::whereHas('profile', function ($q) {
            $q->active();
        })->whereHas('roles', function ($q) {
            $q->where('name', 'employee');
        })->get();
    }

    //  Helper to extract and format project attributes
    private function mapProjectData(array $data): array
    {
        return [
            'project_name' => $data['project_name'],
            'logo' => $data['logos'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'priority' => $data['priority'],
            'project_value' => $data['project_value'],
            'file_name' => $data['projectFiles'] ?? null,
            'status' => $data['status'],
            'price_type' => $data['price_type'],
            'description' => $data['description'],
        ];
    }

    // Helper to sync all relationships and return the raw changes
    private function syncProjectRelationships(Project $project, array $data): array
    {
        return [
            'member' => $project->projectMembers()->sync($data['members'] ?? []),
            'tl' => $project->projectTls()->sync($data['teamleads'] ?? []),
            'pm' => $project->projectManagers()->sync($data['projectmanagers'] ?? []),
            'client' => $project->projectClients()->sync($data['clients'] ?? []),
        ];
    }

    //  Store Method
    public function storeProject(array $data)
    {
        $attributes = array_merge($this->mapProjectData($data), ['user_id' => auth()->id()]);
        $project = Project::create($attributes);

        $this->syncProjectRelationships($project, $data);

        return $project;
    }

    // Update Method
    public function updateProject(Project $project, array $data)
    {
        $project->update($this->mapProjectData($data));

        $changes = $this->syncProjectRelationships($project, $data);

        // Extracting detached and attached user IDs using collections
        $removedUserIds = collect($changes)->pluck('detached')->flatten()->unique();
        $addedUserIds = collect($changes)->pluck('attached')->flatten()->unique();

        // Fetch users if the collections are not empty
        $project->added_users = User::whereIn('id', $addedUserIds ?? [])->get();

        $project->removed_users = User::whereIn('id', $removedUserIds ?? [])->get();

        return $project;
    }

    public function getEmployeesProjectNotification(Project $project, int $excludeUserId)
    {
        $employees = $project->projectMembers
            ->merge($project->projectTls)
            ->merge($project->projectManagers)
            ->merge($project->projectClients);

        return $employees->where('id', '!=', $excludeUserId)->unique('id');
    }

    public function destroyProject(Project $project)
    {
        return $project->delete();

    }
}
//  public function storeProject(array $data)
//     {
//         $project = Project::create([
//             'project_name' => $data['project_name'],
//             'logo' => $data['logos'],
//             'start_date' => $data['start_date'],
//             'end_date' => $data['end_date'],
//             'priority' => $data['priority'],
//             'project_value' => $data['project_value'],
//             'file_name' => $data['projectFiles'],
//             'status' => $data['status'],
//             'price_type' => $data['price_type'],
//             'description' => $data['description'],
//             'user_id' => auth()->id(),
//         ]);

//         $project->projectMembers()->sync($data['members'] ?? []);
//         $project->projectTls()->sync($data['teamleads'] ?? []);
//         $project->projectManagers()->sync($data['projectmanagers'] ?? []);
//         $project->projectClients()->sync((array) ($data['clients'] ?? []));

//         return $project;

//     }
//  public function updateProject(Project $project, array $data): array
//     {
//         $project->update([
//             'project_name' => $data['project_name'],
//             'logo' => $data['logos'] ?? $project->logo,
//             'start_date' => $data['start_date'],
//             'end_date' => $data['end_date'],
//             'priority' => $data['priority'],
//             'project_value' => $data['project_value'],
//             'file_name' => $data['projectFiles'] ?? $project->file_name,
//             'status' => $data['status'] ?? $project->status,
//             'price_type' => $data['price_type'],
//             'description' => $data['description'],
//         ]);

//         // Sync and capture changes
//         $memberChanges = $project->projectMembers()->sync($data['members'] ?? []);
//         $tlChanges = $project->projectTls()->sync($data['teamleads'] ?? []);
//         $pmChanges = $project->projectManagers()->sync($data['projectmanagers'] ?? []);
//         $clientChanges = $project->projectClients()->sync((array) ($data['clients'] ?? []));

//         // Users completely removed from the project
//         $removedUserIds = collect($memberChanges['detached'] ?? [])
//             ->merge($tlChanges['detached'] ?? [])
//             ->merge($pmChanges['detached'] ?? [])
//             ->merge($clientChanges['detached'] ?? [])
//             ->unique();

//         // Users newly added to the project
//         $addedUserIds = collect($memberChanges['attached'] ?? [])
//             ->merge($tlChanges['attached'] ?? [])
//             ->merge($pmChanges['attached'] ?? [])
//             ->merge($clientChanges['attached'] ?? [])
//             ->unique();

//         // Fetch User instances for notifications
//         $addedUsers = $addedUserIds->isNotEmpty() ? User::whereIn('id', $addedUserIds)->get() : collect();
//         $removedUsers = $removedUserIds->isNotEmpty() ? User::whereIn('id', $removedUserIds)->get() : collect();

//         return [
//             'project' => $project,
//             'added_users' => $addedUsers,
//             'removed_users' => $removedUsers,
//         ];
//     }
