<?php

namespace App\Services\SMS;

use Illuminate\Support\Facades\Http;

class SmSService
{
    protected $baseUrl;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->baseUrl = config('services.sms.base_url');
        $this->username = config('services.sms.username');
        $this->password = config('services.sms.password');
    }

    public function send(string $phone, string $message)
    {
        return Http::get("{$this->baseUrl}/sendbulksms.php", [
            'user_name' => $this->username,
            'user_pass' => $this->password,
            'sender' => $this->username,
            'mobile' => $phone,
            'type' => 0,
            'text' => $message,
        ])->body();
    }

    public function sendVerifyPhoneCode($phone, $code)
    {
        $message = __('app.verify_phone_code_message', ['code' => $code]);
        return $this->send($phone, $message);
    }
}
