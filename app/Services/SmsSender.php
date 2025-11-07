<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class SmsSender
{
    public function send(string $to, string $message): bool
    {
        $driver = config('visitation.sms.driver', 'log');

        if (empty($to)) {
            return false;
        }

        if ($driver === 'twilio') {
            $sid = config('visitation.sms.twilio.sid');
            $token = config('visitation.sms.twilio.token');
            $from = config('visitation.sms.twilio.from');
            if (empty($sid) || empty($token) || empty($from)) {
                Log::error('Twilio configuration missing. SMS not sent.');
                return false;
            }

            try {
                $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";
                $response = Http::withBasicAuth($sid, $token)->asForm()->post($url, [
                    'From' => $from,
                    'To' => $to,
                    'Body' => $message,
                ]);

                if ($response->successful()) {
                    return true;
                }

                Log::error('Twilio SMS failed: ' . $response->body());
                return false;
            } catch (\Exception $e) {
                Log::error('Twilio SMS exception: ' . $e->getMessage());
                return false;
            }
        }

        // default: log driver
        Log::info("SMS to {$to}: {$message}");
        return true;
    }
}
