<?php

namespace App\Http\Controllers\UserApi;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Exception;

class BannerController extends Controller
{
    /**
     * Get All Active Banners
     */
    public function bannerList()
    {
        try {
            $banners = Banner::where('status', 1)->latest()->get()
                ->map(function ($banner) {
                    $banner->image = asset('storage/' . $banner->image);
                    return $banner;
                });

            return response()->json([
                'status' => true,
                'message' => 'Banner list fetched successfully',
                'data' => $banners
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
