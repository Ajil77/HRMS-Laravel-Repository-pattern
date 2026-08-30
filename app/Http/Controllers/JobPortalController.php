<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Services\JobPortalService;
use Illuminate\Http\Request;

class JobPortalController extends Controller
{
    //
    protected $jobPortalService;

    // Inject your JobPortalService via the constructor
    public function __construct(JobPortalService $jobPortalService)
    {
        $this->jobPortalService = $jobPortalService;
    }

    public function index()
    {
        $jobs = $this->jobPortalService->getAdminJobs();

        return view('job-managment', compact('jobs'));
    }

    public function store(StoreJobRequest $request)
    {

        $this->jobPortalService->storeJobData($request->validated(), $request->file('jobimage'));

        return redirect()->back();
    }

    public function update(UpdateJobRequest $request, $id)
    {

        $this->jobPortalService->updateJobData($id, $request->validated(), $request->file('jobimage'));

        return redirect()->back();
    }

    public function jobUserView(Request $request)
    {
        $jobs = $this->jobPortalService->getUserJobs($request->only(['title', 'city']));

        return view('jobs.jobportal', compact('jobs'));
    }

    // public function jobApply(JobApplyRequest $request)
    // {
    //     try {
    //         // Assuming your Service or a dedicated CandidateService handles job application logic
    //         // Pass $request->validated() and $request->file('resume') appropriately
    //         return redirect()->back();
    //     } catch (Exception $e) {
    //         return redirect()->back()->with('error', $e->getMessage());
    //     }
    // }
}
