<?php

namespace App\Service\Auth;

use App\DTO\Auth\AuthDTO;
use App\DTO\Auth\AuthSetSession;
use App\Repository\Auth\AuthRepository;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private AuthRepository $authRepository)
    {
    }
    public function createUser(AuthDTO $authDTO)
    {
        $this->authRepository->createUser($authDTO);
    }

    public function SetSession(AuthSetSession $authDTO,Request $request):bool
    {
        if (Auth::attempt(['email' => $authDTO->email, 'password' => $authDTO->password])) {
            $request->session()->regenerate();
            return true;
        }
        throw ValidationException::withMessages([
            'email' => ['اطلاعات ورود صحیح نیست.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

}
