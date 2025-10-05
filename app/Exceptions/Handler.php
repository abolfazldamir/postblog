<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler {
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void {
    }

    public function render($request, \Throwable $exception)
    {
        if ($exception instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
            return response()->view('errors.429', [
                'seconds' => $exception->getHeaders()['Retry-After'] ?? 60
            ], 429);
        }

        return parent::render($request, $exception);
    }

}
