<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginThrottle
{
    protected $maxAttempts = 5;
    protected $decaySeconds = 60;

    public function handle(Request $request, Closure $next)
    {
        $key = Str::lower($request->input('email')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->route('auth.login')
                ->withErrors(['email' => "تعداد تلاش‌ها زیاد بوده است. لطفاً بعد از {$seconds} ثانیه دوباره تلاش کنید."])
                ->withInput($request->only('email'));
        }

        RateLimiter::hit($key, $this->decaySeconds);

        return $next($request);
    }
}
