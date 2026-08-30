<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Http\Requests\EmailValidateRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login()
    {
        return view('auth.login');
    }

    // login post
    public function postLogin(AuthRequest $request)
    {

        $credentials = $request->validated();
        $result = $this->authService->attemptLogin($credentials);

        if ($result['status'] === 'unauthorized') {
            abort(403, $result['message']);
        }

        if ($result['status'] === 'success') {

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'An unknown auth processing error occurred.']);

    }

    // logout function
    public function logout()
    {
        $this->authService->performLogout();

        return to_route('login')->withSuccess('logout successfully');
    }

    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function emailCheck(EmailValidateRequest $request)
    {
        $request->validated();

        if ($this->authService->sendResetLink($request->email)) {
            return redirect()->back()->withSuccess('email send');
        }
    }

    public function showResetForm(Request $request, $token)
    {
        $verification = $this->authService->verifyToken($token);

        return view('auth.forgot-password-link', ['token' => $token]);
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $request->validated();

        if ($this->authService->resetPassword($request->token, $request->password)) {
            return to_route('login')->with('success', 'Password has been changed');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
