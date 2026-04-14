<?php

namespace App\Http\Controllers\Api\ContactUs;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactUs\ContactUsRequest;
use App\Models\ContactUsMessage;
use Illuminate\Http\JsonResponse;

class ContactUsController extends Controller
{
    public function store(ContactUsRequest $request): JsonResponse
    {
        $message = ContactUsMessage::create($request->validated());

        return successResponse(__('app.api.messages.contact_us_message_created'), [], 201);
    }

    
}