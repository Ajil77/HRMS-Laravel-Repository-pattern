<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    //

    use AuthorizesRequests;

    protected $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index()
    {
        $this->authorize('viewAny', Project::class);

        $clients = $this->projectService->getClientData();
        $members = $this->projectService->getMemberData();
        $manager = $this->projectService->getManagerData();
        $teamlead = $this->projectService->getLeadData();
        [
            'projects' => $projects,
            'active_count' => $activeCount,
            'inactive_count' => $inactiveCount,
            'total_projects' => $totalProject,
            'high_priority' => $highPriority,
            'medium_priority' => $mediumPriority,
            'low_priority' => $lowPriority,
        ] = $this->projectService->getProjectData();

        return view('Projects.project-management', compact('clients', 'members', 'manager', 'teamlead', 'projects', 'activeCount', 'inactiveCount', 'totalProject', 'highPriority', 'mediumPriority', 'lowPriority'));
    }

    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);
        $this->projectService->storeProjectData($request->validated(), $request->file('logo'), $request->file('file_name'));

        return to_route('projects.index')->with('success', 'project data created');

    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $this->projectService->updateProjectData($project, $request->validated(), $request->file('logo'), $request->file('file_name'));

        return redirect()->back()->with('success', 'project data updated');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $this->projectService->destroyProjectData($project);

        return redirect()->back()->with('success', 'project data deleted');
    }
}
