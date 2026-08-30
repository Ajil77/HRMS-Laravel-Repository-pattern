<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\AuthRepositoryInterface;
use Auth;

class AuthRepository implements AuthRepositoryInterface
{
    public function findByEmail(string $email)
    {
        return User::with('roles')->where('email', $email)->first();
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
    }

    public function findByToken(string $token)
    {
        return User::where('reset_token', $token)->first();
    }

    public function update(int $userId, array $data)
    {
        return User::where('id', $userId)->update($data);
    }
}
