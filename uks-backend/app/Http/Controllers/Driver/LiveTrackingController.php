<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LiveTrackingController extends Controller
{
    /**
     * Update Driver's current location
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        try {
            $driver = Auth::guard('driver')->user();

            if (!$driver) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $driver->update([
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Location updated successfully',
                'data' => [
                    'latitude' => $driver->latitude,
                    'longitude' => $driver->longitude,
                    'updated_at' => $driver->updated_at
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update location: ' . $e->getMessage()
            ], 500);
        }
    }
}
