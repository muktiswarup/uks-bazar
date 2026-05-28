<?php

namespace App\Services;

use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

class RazorpayService
{
    protected $api;

    public function __construct()
    {
        $this->api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    /**
     * Create a Razorpay UPI QR Code
     * 
     * @param object $order
     * @param float $amount
     * @return object|false
     */
    public function createUpiQr($order, $amount)
    {
        try {
            // Razorpay amount is in paise
            $amountInPaise = round($amount * 100);

            $payload = [
                'type' => 'upi_qr',
                'name' => "Order #{$order->order_no}",
                'usage' => 'single_use',
                'fixed_amount' => true,
                'payment_amount' => $amountInPaise,
                'description' => "Payment for Order #{$order->order_no}",
                'notes' => [
                    'order_id' => $order->id,
                    'driver_collection' => 'true'
                ]
            ];

            $qrCode = $this->api->qrCode->create($payload);

            return $qrCode;

        } catch (\Exception $e) {
            Log::error("Razorpay UPI QR Creation Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Fetch QR Code status
     * 
     * @param string $qrId
     * @return string|false
     */
    public function getQrStatus($qrId)
    {
        try {
            $qr = $this->api->qrCode->fetch($qrId);
            return $qr->status; // active, closed
        } catch (\Exception $e) {
            Log::error("Razorpay QR Status Fetch Error: " . $e->getMessage());
            return false;
        }
    }
}
