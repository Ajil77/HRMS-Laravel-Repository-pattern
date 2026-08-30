<?php

namespace App\Repositories\Eloquent;

use App\Models\Permission;
use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Traits\MapsUserData;
use DB;
use Hash;

class ClientRepository implements ClientRepositoryInterface
{
    use MapsUserData;

    public function clients()
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', 'Client');
        })->with(['profile', 'permissions', 'roles'])->get();

    }

    public function getPermissions()
    {
        return Permission::whereIn('name', ['project_create', 'project_read', 'project_write', 'project_all', 'project_all', 'project_import', 'project_export', 'project_delete'])->get();

    }

    public function destroyClient(User $user)
    {
        $user->profile()->delete();

        return $user->delete();
    }

    public function totalClients()
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', 'client');
        })->with('profiles')->count();
    }

    public function activeClients()
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', 'client');
        })
            ->whereHas('profile', function ($query) {
                $query->active();
            })
            ->count();

    }

    public function inactiveClients()
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', 'client');
        })
            ->whereHas('profile', function ($query) {
                $query->disabled();
            })
            ->count();
    }

    // for reducing code size
    public function storeClient(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = User::create($this->mapUserData($data));

            $clientRole = Role::where('name', 'Client')->first();
            if ($clientRole) {
                $user->roles()->attach($clientRole->id);
            }

            $user->profile()->create($this->mapProfileData($data));

            if (! empty($data['permissions'])) {
                $user->permissions()->attach($data['permissions']);
            }

            return $user;
        });
    }

    public function find(int $id)
    {
        return User::findOrFail($id);
    }

    public function updateClient(User $client, array $data): User
    {
        return DB::transaction(function () use ($client, $data) {
            $client->update($this->mapUserData($data, $client));

            $client->profile()->update($this->mapProfileData($data, $client->profile));

            $client->permissions()->sync($data['permissions'] ?? []);

            return $client;
        });
    }

    /**
     * Shared mapping helper for User data
     */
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
    //   public function storeClient(array $data)
    // {
    //     return DB::transaction(function () use ($data) {
    //         $user = User::create($this->mapUserData($data));

    //         $clientRole = Role::where('name', 'Client')->first();
    //         if ($clientRole) {
    //             $user->roles()->attach($clientRole->id);
    //         }

    //         $user->profile()->create($this->mapProfileData($data));

    //         if (! empty($data['permissions'])) {
    //             $user->permissions()->attach($data['permissions']);
    //         }

    //         return $user;
    //     });
    // }

    // first old code

    // public function storeClient(array $data)
    // {
    //     return DB::transaction(function () use ($data) {
    //         $user = User::create([
    //             'name' => $data['name'],
    //             'email' => $data['email'],
    //             'password' => Hash::make($data['password']),
    //         ]);
    //         $clientRole = Role::where('name', 'Client')->first();
    //         if ($clientRole) {
    //             $user->roles()->attach($clientRole->id);
    //         }
    //         $user->profile()->create([
    //             'user_name' => $data['user_name'],
    //             'avatar' => $data['avatar_path'],
    //             'phone_number' => $data['phone_number'],
    //             'joining_date' => $data['joining_date'],
    //             'about' => $data['about'],
    //             'status' => $data['status'],
    //             'birth_date' => $data['birth_date'],
    //         ]);

    //         if (! empty($data['permissions'])) {
    //             $user->permissions()->attach($data['permissions']);
    //         }

    //         return $user;

    //     });

    // }

    // public function find(int $id)
    // {
    //     return User::findOrFail($id);
    // }

    // // client details update function
    // public function updateClient(User $client, array $data)
    // {

    //     return DB::transaction(function () use ($client, $data) {

    //         $userData = [
    //             'name' => $data['name'],
    //             'email' => $data['email'],
    //         ];

    //         if (! empty($data['password'])) {
    //             $userData['password'] = Hash::make($data['password']);
    //         }

    //         $client->update($userData);

    //         $client->profile()->update([
    //             'user_name' => $data['user_name'],
    //             'avatar' => $data['avatar_path'] ?? $client->profile->avatar ?? null,
    //             'phone_number' => $data['phone_number'] ?? null,
    //             'joining_date' => $data['joining_date'] ?? null,
    //             'about' => $data['about'] ?? null,
    //             'status' => $data['status'] ?? 'active',
    //             'birth_date' => $data['birth_date'] ?? null,
    //         ]);

    //         if (isset($data['permissions'])) {
    //             $client->permissions()->sync($data['permissions']);
    //         } else {

    //             $client->permissions()->detach();
    //         }

    //         return $client;
    //     });

    // }

}
