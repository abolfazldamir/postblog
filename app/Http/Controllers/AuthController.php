<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterStoreRequest;
use App\Http\Requests\setSessionAuthRequest;
use App\Service\Auth\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    public function register()
    {
        return view('auth.register');
    }

    public function store(RegisterStoreRequest $request)
    {
        try {
            $this->authService->createUser($request->DTO());
            return redirect()->route('auth.login');
        } catch (\Throwable $exception) {
            return view('auth.register')->withErrors($exception->getMessage());
        }
    }

    public function login()
    {
        return view('auth.login');
    }

    public function setSession(setSessionAuthRequest $request)
    {
        try {
            $re = $this->authService->SetSession($request->DTO(), $request);
            return redirect()->route('index');
        } catch (\Throwable $exception) {
            return view('auth.login')->withErrors($exception->getMessage());
        }
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return redirect()->route('auth.login')->with('success', 'خروج با موفقیت انجام شد.');
    }
}
