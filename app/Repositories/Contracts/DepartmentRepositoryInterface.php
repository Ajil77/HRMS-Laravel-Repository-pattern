<?php

namespace App\Repositories\Contracts;

use App\Models\Department;

interface DepartmentRepositoryInterface
{
    //
    public function getDepartment();

    public function storeDepartment(array $data);

    public function updateDepartment(Department $department, array $data);

    public function destroyDepartment(Department $department);
}
