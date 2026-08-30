<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(['department_read', 'department_all']);
    }

    public function view(User $user, Department $department): bool
    {
        return $user->hasPermission(['department_read', 'department_all']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission(['department_create', 'department_all']);
    }

    public function update(User $user, Department $department): bool
    {
        return $user->hasPermission(['department_write', 'department_all']);
    }

    public function delete(User $user, Department $department): bool
    {
        return $user->hasPermission(['department_delete', 'department_all']);
    }

    public function restore(User $user, Department $department): bool
    {
        return false;
    }

    public function forceDelete(User $user, Department $department): bool
    {
        return false;
    }
}
