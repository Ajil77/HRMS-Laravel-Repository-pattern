<?php

namespace App\Repositories\Eloquent;

use App\Models\Department;
use App\Models\Permission;
use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Contracts\EmployeeRepositoryInterface;
use App\Traits\MapsUserData;
use DB;
use Hash;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    use MapsUserData;

    public function permissions()
    {
        return Permission::all();
    }

    public function employees()
    {
        $employees = User::with(['profile', 'departments', 'designations', 'roles', 'permissions'])
            ->whereNotIn('id', [1, 2])
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Client'))
            ->get();

        return $employees;
    }

    public function activeDepartments()
    {
        return Department::query()->active()->get();
    }

    public function getRoles()
    {
        return Role::whereNotIn('name', ['Client', 'superAdmin', 'ceo'])->get();
    }

    public function getDeptBasedDesignation($id)
    {
        return Department::query()
            ->active()->with(['designations' => function ($query) {
                $query->active();
            }])->findOrFail($id);
    }

    public function storeEmployee(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create($this->mapUserData($data));

            $user->profile()->create($this->mapProfileData($data));

            $user->departments()->sync((array) ($data['department'] ?? []));
            $user->designations()->sync((array) ($data['designation'] ?? []));

            if (! empty($data['role'])) {
                $user->roles()->attach($data['role']);
            }

            $user->permissions()->attach((array) ($data['permissions'] ?? []));

            return $user;
        });
    }

    public function updateEmployee(User $employee, array $data)
    {
        return DB::transaction(function () use ($employee, $data) {
            $employee->update($this->mapUserData($data, $employee));

            $employee->profile()->update($this->mapProfileData($data, $employee->profile));

            $employee->departments()->sync((array) ($data['department'] ?? []));
            $employee->designations()->sync((array) ($data['designation'] ?? []));

            if (! empty($data['role'])) {
                $employee->roles()->sync((array) $data['role']);
            }

            $employee->permissions()->sync((array) ($data['permissions'] ?? []));

            return $employee;
        });
    }

    // helper functiomn for find id
    public function find(int $id)
    {
        return User::findOrFail($id);
    }

    // end test purpose
    public function destroyEmployee(User $user)
    {
        return DB::transaction(function () use ($user) {
            $user->profile()->delete();
            $user->departments()->detach();
            $user->designations()->detach();
            $user->roles()->detach();
            $user->permissions()->detach();

            return $user->delete();
        });
    }

    public function totalEmployees()
    {
        return User::whereNotIn('id', [1, 2])
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Client'))
            ->with('profile')->count();
    }

    public function activeEmployees()
    {
        return User::whereNotIn('id', [1, 2])
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Client'))
            ->with(['profile' => function ($query) {
                $query->active();
            }])
            ->count();
    }

    public function inactiveEmployees()
    {
        return User::whereNotIn('id', [1, 2])
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Client'))
            ->whereHas('profile', function ($query) {
                $query->disabled();

            })
            ->count();
    }

    public function findWithRelations(string $id, array $relations): ?User
    {
        return User::with($relations)->find($id);
    }

    // profile update sections only for roles -->HR , TL ,Project manager ,employees
    public function updateProfileTransaction(User $employee, array $data): mixed
    {
        return DB::transaction(function () use ($employee, $data) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $employee->update($userData);

            return $employee->profile()->update([
                'user_name' => $data['user_name'],
                'avatar' => $data['avatar_path'] ?? $employee->profile->avatar,
                'phone_number' => $data['phone_number'] ?? $employee->profile->phone_number,

                'joining_date' => $data['joining_date'] ?? $employee->profile->joining_date,
                'about' => $data['about'],
                'status' => $data['status'] ?? $employee->profile->status,
                'birth_date' => $data['birth_date'],
            ]);
        });
    }

    // public function storeEmployee(array $data)
    // {
    //     return DB::transaction(function () use ($data) {
    //         $user = User::create([
    //             'name' => $data['name'],
    //             'email' => $data['email'],
    //             'password' => Hash::make($data['password']),
    //         ]);

    //         $user->profile()->create([
    //             'user_name' => $data['user_name'],
    //             'avatar' => $data['avatar_path'],
    //             'phone_number' => $data['phone_number'],
    //             'joining_date' => $data['joining_date'],
    //             'about' => $data['about'],
    //             'status' => $data['status'],
    //             'birth_date' => $data['birth_date'],
    //         ]);
    //         $user->departments()->sync([$data['department']]);

    //         $user->designations()->sync([$data['designation']]);

    //         $user->roles()->attach($data['role']);
    //         $user->permissions()->attach($data['permissions']);

    //         return $user;

    //     });
    // }

    // public function find(int $id)
    // {
    //     return User::findOrFail($id);
    // }

    // public function updateEmployee(User $employee, array $data)
    // {
    //     return DB::transaction(function () use ($employee, $data) {

    //         $userData = [
    //             'name' => $data['name'],
    //             'email' => $data['email'],
    //         ];

    //         if (! empty($data['password'])) {
    //             $userData['password'] = Hash::make($data['password']);
    //         }

    //         $employee->update($userData);

    //         $employee->profile()->updateOrCreate(
    //             ['user_id' => $employee->id],
    //             [
    //                 'user_name' => $data['user_name'],
    //                 'avatar' => $data['avatar_path'] ?? $employee->profile?->avatar,
    //                 'phone_number' => $data['phone_number'],
    //                 'joining_date' => $data['joining_date'],
    //                 'about' => $data['about'],
    //                 'status' => $data['status'],
    //                 'birth_date' => $data['birth_date'],
    //             ]
    //         );

    //         $employee->departments()->sync((array) $data['department']);
    //         $employee->designations()->sync((array) $data['designation']);
    //         $employee->roles()->sync([$data['role']]);

    //         if (isset($data['permissions'])) {
    //             $employee->permissions()->sync((array) $data['permissions']);
    //         } else {
    //             $employee->permissions()->detach();
    //         }

    //         return $employee;
    //     });
    // }

    // private function
    // public function updateEmployee(User $employee, array $data)
    // {
    //     return DB::transaction(function () use ($employee, $data) {
    //         $employee->update($this->mapUserData($data, $employee));

    //         $employee->profile()->update($this->mapProfileData($data, $employee->profile));

    //         $employee->departments()->sync((array) ($data['department'] ?? []));
    //         $employee->designations()->sync((array) ($data['designation'] ?? []));

    //         if (! empty($data['role'])) {
    //             $employee->roles()->sync((array) $data['role']);
    //         }

    //         $employee->permissions()->sync((array) ($data['permissions'] ?? []));

    //         return $employee;
    //     });
    // }

    // private function mapUserData(array $data, ?User $user = null): array
    // {
    //     $userData = [
    //         'name' => $data['name'] ?? $user?->name,
    //         'email' => $data['email'] ?? $user?->email,
    //     ];

    //     if (! empty($data['password'])) {
    //         $userData['password'] = Hash::make($data['password']);
    //     }

    //     return array_filter($userData, fn ($value) => $value !== null);
    // }

    // private function mapProfileData(array $data, ?Profile $profile = null): array
    // {
    //     return [
    //         'user_name' => $data['user_name'] ?? $profile?->user_name,
    //         'avatar' => $data['avatar_path'] ?? $profile?->avatar,
    //         'phone_number' => $data['phone_number'] ?? $profile?->phone_number,
    //         'joining_date' => $data['joining_date'] ?? $profile?->joining_date,
    //         'about' => $data['about'] ?? $profile?->about,
    //         'status' => $data['status'] ?? $profile?->status ?? 'active',
    //         'birth_date' => $data['birth_date'] ?? $profile?->birth_date,
    //     ];
    // }

    // public function storeEmployee(array $data)
    // {
    //     return DB::transaction(function () use ($data) {
    //         $user = User::create($this->mapUserData($data));

    //         $user->profile()->create($this->mapProfileData($data));

    //         $user->departments()->sync((array) ($data['department'] ?? []));
    //         $user->designations()->sync((array) ($data['designation'] ?? []));

    //         if (! empty($data['role'])) {
    //             $user->roles()->attach($data['role']);
    //         }

    //         $user->permissions()->attach((array) ($data['permissions'] ?? []));

    //         return $user;
    //     });
    // }

}
