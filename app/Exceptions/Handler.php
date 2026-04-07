<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Throwable;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // You can use this to report to Sentry, Bugsnag, etc.
        });
    }

    public function render($request, Throwable $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            $apiExceptionHandler = new \App\Exceptions\ExceptionHandler();
            return $apiExceptionHandler->handleApiException($exception);
        }

        if ($exception instanceof ModelNotFoundException) {
            return errorResponse(__('app.api.messages.resource_not_found'), 404);
        }

        if ($exception instanceof NotFoundHttpException) {
            return errorResponse(__('app.api.messages.endpoint_not_found'), 404);
        }

        if ($exception instanceof ThrottleRequestsException) {
            return errorResponse(__('app.api.messages.too_many_requests'), 429);
        }


        // Fallback to the default parent handler
        return parent::render($request, $exception);
    }
}
