<?php

namespace App\Services;

use App\Repositories\ApplicationRepository;
use Exception;

class ApplicationService
{
    protected $repository;

    public function __construct(ApplicationRepository $repository)
    {
        $this->repository = $repository;
    }

    public function applyToJob(array $data, $file)
    {
        if ($this->repository->hasAlreadyApplied($data['candidate_id'], $data['job_id'])) {
            throw new Exception("You have already applied for this job.");
        }

        if ($file) {
            $path = $file->store('resumes', 'public');
            $data['resume_path'] = $path;
        }

        return $this->repository->create($data);
    }

    public function changeStatus($applicationId, $status, $userId)
    {
        $application = $this->repository->findWithJob($applicationId);
        if (!$application) {
            throw new Exception("Application not found.");
        }
        if ((int) $application->job->user_id !== (int) $userId) {
            throw new Exception("Unauthorized to update this application.");
        }

        return $this->repository->updateStatus($applicationId, $status);
    }

    public function cancelApplication($applicationId, $candidateId)
    {
        $application = $this->repository->find($applicationId);
        if (!$application) {
            throw new Exception("Application not found.");
        }
        if ((int) $application->candidate_id !== (int) $candidateId) {
            throw new Exception("Unauthorized to cancel this application.");
        }

        return $this->repository->delete($applicationId);
    }
}
