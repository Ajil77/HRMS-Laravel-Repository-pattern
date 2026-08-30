<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    // authorization done at custom middleware
    public function index(Request $request)
    {
        // if ($request->user()->cannot('viewAny', Department::class)) {
        //     abort(403);
        // }

        $departments = $this->departmentService->getDepartmentData();

        return view('Hrm.department-management', compact('departments'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        // if ($request->user()->cannot('create', Department::class)) {
        //     abort(403);
        // }
        $this->departmentService->storeDepartmentData($request->validated());

        return to_route('departments.index')->withSuccess('department created successfully');
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        // if ($request->user()->cannot('update', Department::class)) {
        //     abort(403);
        // }

        $this->departmentService->updateDepartmentData($department, $request->validated());

        return redirect()->back()->withSuccess('department updated successfully');
    }

    public function destroy(Request $request, Department $department)
    {

        // if ($request->user()->cannot('delete', $department)) {
        //     abort(403);
        // }
        $this->departmentService->destroyDepartmentData($department);

        return redirect()->back()->withSuccess('department deleted successfully');
    }
}
