<?php

namespace App\Exceptions;

use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;
use Illuminate\Http\JsonResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use App\Exceptions\HttpException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

const HTTP_UNAUTHORIZED = 401;
const HTTP_FORBIDDEN = 403;
const HTTP_NOT_FOUND = 404;
const HTTP_UNPROCESSABLE_ENTITY = 422;
const HTTP_INTERNAL_SERVER_ERROR = 500;
const ERROR_STATUS = false;

class ExceptionHandler
{
    /**
     * Handle API exceptions.
     *
     * @param Throwable $e
     * @return JsonResponse
     */
    public function handleApiException(Throwable $e): JsonResponse
    {
        Log::error('API Exception: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);

        if ($e instanceof AuthenticationException)
            return jsonResponse(false, 401, trans('app.unauthenticated'));

        if ($e instanceof AuthorizationException)
            return jsonResponse(false, 403, trans('app.unauthorized'));

        if ($e instanceof NotFoundHttpException)
            return jsonResponse(false, 404, trans('app.not_found'));

        if ($e instanceof ValidationException)
            return jsonResponse(false, 422, 'validation error', ['errors' => $e->errors()]);

        if ($e instanceof HttpException)
            return jsonResponse(false, $e->getStatusCode(), $e->getMessage(), $e->getData());

        if ($e instanceof ThrottleRequestsException)
            return jsonResponse(false, 429, trans('app.api.messages.too_many_requests'));

        return jsonResponse(false, 500, $e->getMessage());
    }
}
