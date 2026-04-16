<?php

namespace App\Services\Verification\Channels;

use App\Services\Verification\Contracts\VerificationChannelInterface;
use Illuminate\Support\Facades\Http;

class WhatsAppVerificationChannel implements VerificationChannelInterface
{
    public function send(string $national_id, string $target, string $code): void
    {
        Http::withToken(config('services.whatsapp.token'))
            ->post(config('services.whatsapp.url'), [
                "messaging_product" => "whatsapp",
                "to" => $target,
                "type" => "template",
                "template" => [
                    "name" => "verification_code",
                    "language" => ["code" => "en"],
                    "components" => [
                        [
                            "type" => "body",
                            "parameters" => [
                                ["type" => "text", "text" => $code]
                            ]
                        ]
                    ]
                ]
            ]);
    }

    public function markAsVerified(string $target): void
    {
        return;
    }

    public function saveTarget(string $national_id, string $target): void
    {
        // Citizen::where('national_id', $national_id)->update([
        //     'whatsapp_verified_at' => now(),
        // ]);
    }
}