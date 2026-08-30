<?php

namespace App\Repositories\Contracts;

use App\Models\Project;

interface ProjectRepositoryInterface
{
    //
    public function projects();

    public function clients();

    public function getTeamLeads();

    public function getProjectMangers();

    public function getProjectMembers();

    public function storeProject(array $data);

    public function getEmployeesProjectNotification(Project $project, int $excludeUserId);

    public function updateProject(Project $project, array $data);

    public function destroyProject(Project $project);
}
