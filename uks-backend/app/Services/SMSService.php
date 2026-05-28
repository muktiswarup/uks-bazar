<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SMSService
{
    protected $apiKey;
    protected $senderId;
    protected $baseUrl = 'https://www.smsgatewayhub.com/api/mt/SendSMS';

    public function __construct()
    {
        $this->apiKey = config('services.sms_gatewayhub.api_key');
        $this->senderId = config('services.sms_gatewayhub.sender_id');
    }

    /**
     * Send an OTP to a specific phone number
     * 
     * @param string $phone
     * @param string|int $otp
     * @return bool|string
     */
    public function sendOtp($phone, $otp)
    {
        $message = "Dear Customer, your OTP for UKS BAZAR is " . $otp . " . It is valid for 10 minutes. Do not share this OTP with anyone. UKS BAZAR";
        return $this->sendSMS($phone, $message);
    }

    /**
     * Send a generic SMS message
     * 
     * @param string $phone
     * @param string $message
     * @return bool|string
     */
    private function sendSMS($phone, $message)
    {
        try {
            $response = Http::withoutVerifying()->get($this->baseUrl, [
                'APIKey'   => $this->apiKey,
                'senderid' => $this->senderId,
                'channel'  => 2,
                'DCS'      => 0,
                'flashsms' => 0,
                'number'   => $phone,
                'text'     => $message,
                'route'    => 1,
            ]);

            Log::info("SMS Gateway Response: " . $response->body());

            if ($response->successful()) {
                return $response->body();
            }

            return false;
        } catch (\Exception $e) {
            Log::error("SMS Gateway Error: " . $e->getMessage());
            return false;
        }
    }
}
