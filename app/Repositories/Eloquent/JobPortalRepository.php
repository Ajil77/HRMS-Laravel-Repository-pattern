<?php

namespace App\Repositories\Eloquent;

use App\Models\Jobportal;
use App\Repositories\Contracts\JobPortalRepositoryInterface;

class JobPortalRepository implements JobPortalRepositoryInterface
{
    public function getAllJobs()
    {
        return Jobportal::all();
    }

    public function getActiveJobsWithFilters(array $filters)
    {
        $query = Jobportal::query()
            ->where('status', 'active')
            ->where('expire_date', '>', now()->toDateString());

        if (! empty($filters['title'])) {
            $query->where('title', 'like', '%'.$filters['title'].'%');
        }

        if (! empty($filters['city'])) {
            $query->where('city', 'like', '%'.$filters['city'].'%');
        }

        return $query->get();
    }

    public function storeJob(array $data)
    {
        return Jobportal::create($data);
    }

    public function updateJob(Jobportal $jobportal, array $data)
    {

        $job->update($data);

        return $job;
    }
}
