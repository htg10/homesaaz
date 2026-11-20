<?php

/*
|--------------------------------------------------------------------------
| OTP Login (phone number + SMS OTP, one active session per user)
|--------------------------------------------------------------------------
*/

return [

    // Column in Online_Tbl_Users that stores the login mobile number.
    'phone_column' => env('AUTH_PHONE_COLUMN', 'MobileNo'),

    'otp_length'        => 6,
    'otp_ttl_minutes'   => 15,    // OTP valid for this long (account for SMS delivery delay)
    'max_attempts'      => 3,     // wrong tries before OTP is burned
    'resend_seconds'    => 60,    // gap between two OTP sends to same number (1 minute)
    'send_limit'        => 5,     // max OTP sends per number ...
    'send_window_min'   => 15,    // ... within this many minutes

    /*
    | SMS gateway (canlog.in). driver:
    |   log  -> no SMS is sent (development). OTP is NOT written to the log.
    |   http -> sends the SMS through SMS_API_URL (see SmsSender).
    | Credentials come from .env only (SMS_USER, SMS_PASSWORD, ...), never put them in code.
    */
    'sms' => [
        'driver'    => env('SMS_DRIVER', 'log'),
        'url'       => env('SMS_API_URL', 'https://www.canlog.in/api/mt/SendSMS'),
        'user'      => env('SMS_USER'),
        'password'  => env('SMS_PASSWORD'),
        'sender_id' => env('SMS_SENDER_ID', 'HOMSAZ'),
        'channel'   => env('SMS_CHANNEL', 'Trans'),
        // Must be the DLT-approved template text EXACTLY. {otp} is replaced with the OTP.
        // DLT template ID from the TRAI portal (1777179204751201988). Sent to canlog once their parameter name is confirmed.
        'dlt_template_id' => env('SMS_DLT_TEMPLATE_ID'),
        'template'  => env('SMS_TEMPLATE', 'Dear {name} your OTP for HomeSaaz official App login is {otp}.Valid for 1 minutes. Do not share it with anyone. HOMESAAZ'),
    ],
];