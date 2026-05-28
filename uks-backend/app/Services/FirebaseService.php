<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    /**
     * Send a real-time notification ping to Firebase RTDB
     * 
     * @param string $target Target node (e.g., 'vendor_1', 'admin', 'driver_5')
     * @param string $type Type of event (e.g., 'new_order', 'registration', 'cancellation')
     * @param string $title Title of the notification
     * @param string $message Detailed message
     * @param array $extra Additional data (order_id, amount, etc.)
     * @return bool
     */
    public static function send($target, $type, $title, $message, $extra = [])
    {
        try {
            $firebaseUrl = env('FIREBASE_DATABASE_URL');
            $firebaseApiKey = env('FIREBASE_API_KEY');

            if (!$firebaseUrl || !$firebaseApiKey) {
                return false;
            }

            // 1. Log to Database for Auditing
            $log = \App\Models\NotificationLog::create([
                'target' => $target,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'extra_data' => $extra
            ]);

            $url = rtrim($firebaseUrl, '/') . "/notifications/{$target}.json?auth=" . $firebaseApiKey;

            $payload = [
                'log_id' => $log->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'timestamp' => now()->timestamp,
                'created_at' => now()->toDateTimeString(),
            ];

            // Merge extra data if provided
            if (!empty($extra)) {
                $payload = array_merge($payload, $extra);
            }

            $response = Http::withoutVerifying()->timeout(5)->post($url, $payload);

            if ($response->successful()) {
                return true;
            } else {
                Log::warning("Firebase Service Ping Rejected [{$target}]: " . $response->status());
                return false;
            }

        } catch (\Exception $e) {
            Log::error("Firebase Service Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Convenience method for Admin notifications
     */
    public static function notifyAdmin($type, $title, $message, $extra = [])
    {
        return self::send('admin', $type, $title, $message, $extra);
    }

    /**
     * Convenience method for Vendor notifications
     */
    public static function notifyVendor($vendorId, $type, $title, $message, $extra = [])
    {
        return self::send("vendor_{$vendorId}", $type, $title, $message, $extra);
    }

    /**
     * Convenience method for Driver notifications
     */
    public static function notifyDriver($driverId, $type, $title, $message, $extra = [])
    {
        return self::send("driver_{$driverId}", $type, $title, $message, $extra);
    }
}
