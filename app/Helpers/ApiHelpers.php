<?php

use App\Models\Citizen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\JsonResponse;

if (!function_exists("jsonResponse")) {
    function jsonResponse(bool $status, int $code, string $message, array $extraData = []): \Illuminate\Http\JsonResponse
    {

        $responseData = array_merge([
            "status" => $status,
            "code" => $code,
            "message" => $message
        ], $extraData);

        return response()->json($responseData, $code);
    }
}


if (!function_exists('authUser')) {
    function authUser() : Citizen | JsonResponse 
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return jsonResponse(false, 404, __('auth.user_not_found'));
        }

        return $user;
    }
}

if (!function_exists(__NAMESPACE__ . '\is_assoc')) {
    function is_assoc(array $arr): bool {
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}



if (!function_exists('successResponse')) {
    function successResponse($message, $data = [], $code = 200)
    {
        return jsonResponse(true, $code, $message, $data);
    }
}

if (!function_exists('errorResponse')) {
    function errorResponse($message, $code)
    {
        return jsonResponse(false, $code, $message);
    }
}


if (!function_exists('frontendUrl')) {
    function frontendUrl($path)
    {
        return config('app.frontend_url') . '/' . $path;
    }
}


