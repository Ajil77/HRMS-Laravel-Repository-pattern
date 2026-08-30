<?php

namespace App\Repositories\Contracts;

use App\Models\Designation;

interface DesignationRepositoryInterface
{
    //
    public function getDesignation();

    public function activeDepartment();

    public function storeDesignation(array $data);

    public function updateDesignation(Designation $designation, array $data);

    public function destroyDesignation(Designation $designation);
}
