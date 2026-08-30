<?php

namespace App\Services;

use App\Repositories\Contracts\DepartmentRepositoryInterface;

class DepartmentService
{
    /**
     * Create a new class instance.
     */
    protected $departmentRepo;

    public function __construct(DepartmentRepositoryInterface $departmentRepo)
    {
        //
        $this->departmentRepo = $departmentRepo;
    }

    public function getDepartmentData()
    {

        return $this->departmentRepo->getDepartment();
    }

    public function storeDepartmentData(array $data)
    {

        return $this->departmentRepo->storeDepartment($data);
    }

    public function updateDepartmentData($department, $data)
    {

        return $this->departmentRepo->updateDepartment($department, $data);

    }

    public function destroyDepartmentData($department)
    {

        return $this->departmentRepo->destroyDepartment($department);
    }
}
