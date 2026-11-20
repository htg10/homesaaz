<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Sends the login OTP through the canlog.in MT (SendSMS) API.
 *
 * GET {SMS_API_URL}?user=&password=&senderid=&channel=&DCS=0&flashsms=0&number=&text=
 *
 * The OTP itself is never written to any log file.
 */
class SmsSender
{
    public static function send(string $phone, string $otp, string $name = ''): void
    {
        $cfg = config('auth_otp.sms');
        $message = str_replace(['{name}', '{otp}'], [$name, $otp], (string) $cfg['template']);

        if (($cfg['driver'] ?? 'log') === 'log') {
            // Development: no SMS is sent. Nothing sensitive is logged.
            Log::info('[OTP-LOG-DRIVER] SMS not sent (SMS_DRIVER=log) for phone ending ' . substr($phone, -4));
            return;
        }

        if (empty($cfg['url']) || empty($cfg['user']) || empty($cfg['password'])) {
            throw new RuntimeException('SMS_API_URL, SMS_USER or SMS_PASSWORD is not set.');
        }

        $response = Http::timeout(15)->get($cfg['url'], [
            'user'     => $cfg['user'],
            'password' => $cfg['password'],
            'senderid' => $cfg['sender_id'],
            'channel'  => $cfg['channel'],
            'DCS'      => 0,
            'flashsms' => 0,
            'number'   => $phone,
            'text'     => $message,
            'route'    => 1,
        ]);

        $body = trim((string) $response->body());

        // canlog returns XML: <ErrorCode>000</ErrorCode> on success.
        // Extract ErrorCode from XML or JSON response.
        $code = '';

        // Try JSON first
        $json = json_decode($body, true);
        if (is_array($json) && isset($json['ErrorCode'])) {
            $code = (string) $json['ErrorCode'];
        } else {
            // Try XML
            try {
                $xml = @simplexml_load_string($body);
                if ($xml && isset($xml->ErrorCode)) {
                    $code = (string) $xml->ErrorCode;
                }
            } catch (\Throwable $e) {
                // Neither JSON nor XML
            }
        }

        // Temporary logging for debugging SMS response
        Log::info('SMS Gateway Response - DEBUG', [
            'http_status' => $response->status(),
            'error_code' => $code,
            'phone_end' => substr($phone, -4),
            'full_response' => mb_substr($body, 0, 500),
            'channel' => $cfg['channel'],
        ]);

        if ($response->failed() || $code !== '000') {
            Log::error('SMS gateway rejected the OTP request', [
                'status' => $response->status(),
                'phone_end' => substr($phone, -4),
                'response' => mb_substr($body, 0, 200),
            ]);
            throw new RuntimeException('SMS gateway rejected the request.');
        }
    }
}