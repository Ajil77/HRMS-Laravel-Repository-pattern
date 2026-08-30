<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use App\Services\EmployeeService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EmployeeController extends Controller
{
    // for policies authorzation
    use AuthorizesRequests;

    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index(Request $request)
    {
        //   $user = auth()->user();

        abort_if(! Gate::any(['employee_read', 'employee_all']), 403);
        //   $this->authorize('viewAny', Employee::class);

        $permissions = $this->employeeService->getPermissionList();
        $departments = $this->employeeService->getdepartmentData();
        $roles = $this->employeeService->getRolesData();
        $employees = $this->employeeService->getEmployeeData();
        $totalEmployeeCount = $this->employeeService->totalEmployeesData();
        $activeEmployeeCount = $this->employeeService->activeEmployeeData();
        $inActiveEmployeeCount = $this->employeeService->inactiveEmployeeData();

        // dd($roles);
        return view('Hrm.employee-management', compact('permissions', 'departments', 'roles', 'employees', 'totalEmployeeCount', 'activeEmployeeCount', 'inActiveEmployeeCount'));
    }

    public function getDesgnation($id)
    {
        $department = $this->employeeService->getDepartmentBasedDesignationData($id);

        return response()->json($department->designations);
    }

    public function store(StoreEmployeeRequest $request)
    {
        //  $this->authorize('create', Employee::class);

        abort_if(! Gate::any(['employee_create', 'employee_all']), 403);
        $this->employeeService->storeEmployeeData($request->validated(), $request->file('avatar'));

        return to_route('employees.index')->with('success', 'employee data created successfully');
    }

    public function update(UpdateEmployeeRequest $request, User $user)
    {
        abort_if(! Gate::any(['employee_write', 'employee_all']), 403);
        //   $this->authorize('update', $user);
        $this->employeeService->updateEmployeeData($user, $request->validated(), $request->file('avatar'));

        return redirect()->back()->with('success', 'Employee data updated successfully');
    }

    public function destroy(User $user)
    {
        //  $this->authorize('delete', Employee::class);
        abort_if(! Gate::any(['employee_delete', 'employee_all']), 403);
        $this->employeeService->destroyUserData($user);

        return redirect()->back()->with('success', 'Employee details deleted successfully');
    }

    public function show($id)
    {
        // if(auth()->user()->hasRole('superAdmin')|| auth()->hasRole('Client'))
        //     {
        //         abort(403);
        //     }

        $user = $this->employeeService->editProfile($id);

        return view('profiles.profile-update', compact('user'));
    }

    public function updateProfile(UpdateProfileRequest $request, $id)
    {

        $this->employeeService->updateProfileData($id, $request->validated(), $request->file('avatar'));

        return redirect()->back()->with('success', 'Profile updated successfully');
    }
}
