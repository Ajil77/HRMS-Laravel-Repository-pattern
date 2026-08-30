<?php

namespace App\Services;

use App\Repositories\Contracts\DesignationRepositoryInterface;

class DesignationService
{
    /**
     * Create a new class instance.
     */
    protected $designationRepo;

    public function __construct(DesignationRepositoryInterface $designationRepo)
    {
        //
        $this->designationRepo = $designationRepo;
    }

    public function designationList()
    {
        return $this->designationRepo->getDesignation();
    }

    public function activeDepartmentList()
    {
        return $this->designationRepo->activeDepartment();
    }

    public function storeDesignationtData($data)
    {
        return $this->designationRepo->storeDesignation($data);
    }

    public function updateDesignationData($designation, $data)
    {
        return $this->designationRepo->updateDesignation($designation, $data);
    }

    public function destroyDesignationData($designation)
    {
        return $this->designationRepo->destroyDesignation($designation);
    }
}
