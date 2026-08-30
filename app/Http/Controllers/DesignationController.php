<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDesignationRequest;
use App\Http\Requests\UpdateDesignationRequest;
use App\Models\Designation;
use App\Services\DesignationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DesignationController extends Controller
{
    // for authroization
    use AuthorizesRequests;

    protected $designationService;

    public function __construct(DesignationService $designationService)
    {
        $this->designationService = $designationService;
    }

    public function index()
    {
        $this->authorize('viewAny', Designation::class);
        $designations = $this->designationService->designationList();
        $activeDepartments = $this->designationService->activeDepartmentList();

        return view('Hrm.designation-management', compact('activeDepartments', 'designations'));
    }

    public function store(StoreDesignationRequest $request)
    {
        $this->authorize('create', Designation::class);
        $this->designationService->createDesignationtData($request->validated());

        return to_route('designations.index')->withSuccess('designation created successfully');

    }

    public function update(UpdateDesignationRequest $request, Designation $designation)
    {

        // 2. Pass the instance ($designation) instead of the class string
        $this->authorize('update', $designation);
        $this->designationService->storeDesignationtData($designation, $request->validated());

        return redirect()->back()->with('success', 'Data updated successfully.');
    }

    public function destroy(Designation $designation)
    {
        $this->authorize('delete', $designation);
        $this->designationService->destroyDesignationData($designation);

        return redirect()->back()->with('success', 'designation deleted successfully');
    }
}
