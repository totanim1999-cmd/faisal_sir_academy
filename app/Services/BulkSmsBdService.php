<?php

namespace App\Services;

use App\Models\SmsSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BulkSmsBdService
{
    public function send(string $phone, string $message): bool
    {
        $settings = SmsSetting::current();

        if (! $settings->is_enabled || ! $settings->api_key || ! $settings->sender_id) {
            Log::warning('SMS not sent — Bulk SMS BD is not configured/enabled.', ['phone' => $phone]);

            if (! app()->isProduction()) {
                Log::info("[DEV SMS] To: {$phone} — {$message}");
            }

            return false;
        }

        try {
            $response = Http::timeout(10)->get('http://bulksmsbd.net/api/smsapi', [
                'api_key' => $settings->api_key,
                'type' => 'text',
                'number' => $phone,
                'senderid' => $settings->sender_id,
                'message' => $message,
            ]);

            $body = $response->json();
            $responseCode = $body['response_code'] ?? null;

            if ($responseCode == 202) {
                return true;
            }

            Log::error('Bulk SMS BD send failed.', ['phone' => $phone, 'response' => $body]);

            return false;
        } catch (\Throwable $e) {
            Log::error('Bulk SMS BD request error: '.$e->getMessage(), ['phone' => $phone]);

            return false;
        }
    }
}
