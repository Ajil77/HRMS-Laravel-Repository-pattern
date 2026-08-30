<?php

namespace App\Services;

use App\Models\JobPortal;
use App\Repositories\Contracts\JobPortalRepositoryInterface;
use Illuminate\Http\UploadedFile;

class JobPortalService
{
    protected $jobRepository;

    protected $fileService;

    // Inject FileService alongside your Repository
    public function __construct(
        JobPortalRepositoryInterface $jobRepository,
        FileService $fileService
    ) {
        $this->jobRepository = $jobRepository;
        $this->fileService = $fileService;
    }

    public function getAdminJobs()
    {
        return $this->jobRepository->getAllJobs();
    }

    public function getUserJobs(array $filters)
    {
        return $this->jobRepository->getActiveJobsWithFilters($filters);
    }

    public function storeJobData(array $data, ?UploadedFile $image)
    {
        if ($image) {

            $data['jobimage'] = $this->fileService->upload($image, 'job_images');
        }

        $data['user_id'] = auth()->id();

        return $this->jobRepository->storeJob($data);
    }

    public function updateJobData(JobPortal $jobportal, array $data, ?UploadedFile $image)
    {
        if ($image) {

            if (! empty($jobportal->jobimage)) {
                $this->fileService->delete($jobportal->jobimage);
            }

            $data['jobimage'] = $this->fileService->upload($image, 'job_images');
        } else {

            $data['jobimage'] = $jobportal->jobimage;
        }

        $data['user_id'] = auth()->id();

        return $this->jobRepository->updateJob($jobportal->id, $data);
    }
}
