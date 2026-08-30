<?php

namespace App\Repositories\Eloquent;

use App\Models\Department;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function getDepartment()
    {
        return Cache::remember('departments.all', now()->addMinutes(5), function () {
            return Department::query()
                ->select('id', 'department_name', 'description', 'status')
                ->get();
        });
    }

    public function storeDepartment(array $data)
    {

        $department = Department::create($data);

        Cache::forget('departments.all');

        return $department;
    }

    public function updateDepartment(Department $department, array $data)
    {
        //  $department = Department::findOrFail($id);
        $department->update($data);

        return $department;
    }

    public function destroyDepartment(Department $department)
    {
        $department->delete();

        return $department;
    }
}
