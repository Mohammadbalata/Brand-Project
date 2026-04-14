<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SmsService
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

    public function sendOtp($phone, $code)
    {
        $message = "Your verification code is: {$code}";

        return Http::get("{$this->baseUrl}/sendbulksms.php", [
            'user_name' => $this->username,
            'user_pass' => $this->password,
            'sender' => $this->username,
            'mobile' => $phone,
            'type' => 0,
            'text' => $message,
        ])->body();
    }

    // public function getBalance()
    // {
    //     return Http::get("{$this->baseUrl}/getbalance.php", [
    //         'user_name' => $this->username,
    //         'user_pass' => $this->password,
    //     ])->body();
    // }
}
