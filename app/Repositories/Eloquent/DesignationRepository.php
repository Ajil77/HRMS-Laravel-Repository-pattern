<?php

namespace App\Repositories\Eloquent;

use App\Models\Department;
use App\Models\Designation;
use App\Repositories\Contracts\DesignationRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class DesignationRepository implements DesignationRepositoryInterface
{
    public function getDesignation()
    {
        return Cache::remember('designations.all', now()->addMinutes(5), function () {
            return Designation::with('department')->get();
        });
    }

    public function activeDepartment()
    {
        // scope activity
        return Department::active()->get();
    }

    public function storeDesignation(array $data)
    {

        $designation = Designation::create($data);

        Cache::forget('designations.all');

        return $designation;
    }

    public function updateDesignation(Designation $designation, array $data)
    {

        $designation->update($data);
        Cache::forget('designations.all');

        return $designation;
    }

    public function destroyDesignation(Designation $designation)
    {

        $designation->delete();
        Cache::forget('designations.all');

        return $designation;
    }
}
