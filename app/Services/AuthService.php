<?php

namespace App\Services;

use App\Repositories\Contracts\AuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthService
{
    /**
     * Create a new class instance.
     */
    protected $authRepo;

    public function __construct(AuthRepositoryInterface $authRepo)
    {
        //
        $this->authRepo = $authRepo;
    }

    public function attemptLogin(array $credentials)
    {
        $user = $this->authRepo->findByEmail($credentials['email']);
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return [
                'status' => 'failed',
                'message' => 'The provided credentials do not match our records.',
            ];
        }

        Auth::login($user);

        return [
            'status' => 'success',
            'data' => $user,
            'message' => 'Login successful.',
        ];
    }

    public function performLogout()
    {
        $this->authRepo->logout();
    }

    public function sendResetLink(string $email)
    {
        $user = $this->authRepo->findByEmail($email);

        if (! $user) {
            return false;
        }
        $token = encrypt($user->email.now());
        $this->authRepo->update($user->id, [
            'reset_token' => $token,
            'expire_at' => now()->addMinutes(5),
        ]);
        Mail::send('auth.reset-link', ['token' => $token, 'email' => $user->email], function ($message) use ($user) {
            $message->to($user->email)->subject('Reset Password');
        });

        return true;

    }

    public function verifyToken(string $token)
    {
        $user = $this->authRepo->findByToken($token);

        if (! $user) {
            return ['status' => 'invalid'];
        }

        if (now()->gt($user->expire_at)) {
            $this->authRepo->update($user->id, [
                'reset_token' => null,
                'expire_at' => null,
            ]);

            return ['status' => 'expired'];
        }

        return ['status' => 'valid', 'user' => $user];

    }

    public function resetPassword(string $token, string $password)
    {
        $user = $this->authRepo->findByToken($token);
        if (! $user) {
            return false;
        }

        return $this->authRepo->update($user->id, [
            'password' => Hash::make($password),
            'reset_token' => null,
            'expire_at' => null,
        ]);
    }
}
