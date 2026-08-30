<?php

namespace App\Repositories\Contracts;

use App\Models\JobPortal;

interface JobPortalRepositoryInterface
{
    //
    public function getAllJobs();

    public function getActiveJobsWithFilters(array $filters);

    public function storeJob(array $data);

    public function updateJob(JobPortal $jobportal, array $data);
}
