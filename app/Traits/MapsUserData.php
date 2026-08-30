<?php

namespace App\Traits;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait MapsUserData
{
    /**
     * Shared mapping helper for User data.
     */
    private function mapUserData(array $data, ?User $user = null): array
    {
        $userData = [
            'name' => $data['name'] ?? $user?->name,
            'email' => $data['email'] ?? $user?->email,
        ];

        if (! empty($data['password'])) {
            $userData['password'] = Hash::make($data['password']);
        }

        return array_filter($userData, fn ($value) => $value !== null);
    }

    /**
     * Shared mapping helper for Profile data.
     */
    private function mapProfileData(array $data, ?Profile $profile = null): array
    {
        return [
            'user_name' => $data['user_name'] ?? $profile?->user_name,
            'avatar' => $data['avatar_path'] ?? $profile?->avatar,
            'phone_number' => $data['phone_number'] ?? $profile?->phone_number,
            'joining_date' => $data['joining_date'] ?? $profile?->joining_date,
            'about' => $data['about'] ?? $profile?->about,
            'status' => $data['status'] ?? $profile?->status ?? 'active',
            'birth_date' => $data['birth_date'] ?? $profile?->birth_date,
        ];
    }
}
