<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\EmployeeRepositoryInterface;
use Crypt;

class EmployeeService
{
    /**
     * Create a new class instance.
     */
    protected $employeeRepo;

    protected FileService $fileService;

    public function __construct(EmployeeRepositoryInterface $employeeRepo, FileService $fileService)
    {
        //
        $this->employeeRepo = $employeeRepo;
        $this->fileService = $fileService;
    }

    public function getPermissionList()
    {
        return $this->employeeRepo->permissions();
    }

    public function getEmployeeData()
    {
        return $this->employeeRepo->employees();
    }

    public function getRolesData()
    {
        return $this->employeeRepo->getRoles();
    }

    public function getdepartmentData()
    {
        return $this->employeeRepo->activeDepartments();
    }

    public function getDepartmentBasedDesignationData($id)
    {
        return $this->employeeRepo->getDeptBasedDesignation($id);
    }

    public function storeEmployeeData(array $data, $avatarFile)
    {

        $data['avatar_path'] = $this->fileService->upload($avatarFile, 'avatars');

        return $this->employeeRepo->storeEmployee($data);
    }

    public function updateEmployeeData(User $employee, array $data, $avatarFile)
    {
        $data['avatar_path'] = $avatarFile
            ? $this->fileService->upload($avatarFile, 'avatars')
            : ($employee->profile?->avatar ?? null);

        return $this->employeeRepo->updateEmployee($employee, $data);
    }

    public function destroyUserData($user)
    {
        return $this->employeeRepo->destroyEmployee($user);
    }

    public function totalEmployeesData()
    {
        return $this->employeeRepo->totalEmployees();
    }

    public function activeEmployeeData()
    {
        return $this->employeeRepo->activeEmployees();
    }

    public function inactiveEmployeeData()
    {
        return $this->employeeRepo->inactiveEmployees();
    }

    public function editProfile($id)
    {
        $Decrypt_id = Crypt::decrypt($id);

        if (auth()->id() != $Decrypt_id && ! auth()->user()->roles->contains('name', 'superAdmin')) {
            abort(403, 'Unauthorized access.');
        }

        return $this->employeeRepo->findWithRelations($Decrypt_id, ['profile', 'departments', 'designations', 'roles', 'permissions']);
    }

    public function updateProfileData(string $id, array $data, $avatarFile = null)
    {
        $employee = $this->employeeRepo->find($id);

        if ($avatarFile) {
            $data['avatar_path'] = $avatarFile->store('avatars', 'public');
        } else {
            $data['avatar_path'] = $employee->profile->avatar;
        }

        return $this->employeeRepo->updateProfileTransaction($employee, $data);
    }
}
