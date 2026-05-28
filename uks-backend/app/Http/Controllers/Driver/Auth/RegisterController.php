<?php

namespace App\Http\Controllers\Driver\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Services\SMSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('driver.auth.register');
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contact' => 'required|digits:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        // Check if contact already exists
        if (Driver::where('contact', $request->contact)->exists()) {
            return response()->json(['success' => false, 'message' => 'Mobile number already registered.']);
        }

        $otp = rand(1000, 9999);
        
        $smsService = new SMSService();
        $data = $smsService->sendOtp($request->contact, $otp);
        
        // Store OTP in session
        session([
            'driver_reg_contact' => $request->contact,
            'driver_reg_otp' => $otp,
            'driver_otp_expires_at' => Carbon::now()->addMinutes(10)
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'OTP sent successfully to your mobile!',
            'api_response' => $data
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:4']);

        $storedOtp = session('driver_reg_otp');
        $expiresAt = session('driver_otp_expires_at');

        if (!$storedOtp || Carbon::now()->greaterThan($expiresAt)) {
            return response()->json(['success' => false, 'message' => 'OTP expired. Please resend.']);
        }

        if ($request->otp == $storedOtp) {
            session(['driver_otp_verified' => true]);
            return response()->json(['success' => true, 'message' => 'OTP verified successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid OTP.']);
    }

    public function register(Request $request)
    {
        if (!session('driver_otp_verified')) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Please verify your mobile number first.'], 422);
            }
            return back()->with('error', 'Please verify your mobile number first.');
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'mail'        => 'required|email|unique:drivers,mail',
            'address'     => 'required|string',
            'gender'      => 'required|in:Male,Female,Other',
            'state'       => 'required|string|max:255',
            'district'    => 'required|string|max:255',
            'pincode'     => 'required|digits:6',
            'bank'        => 'required|string|max:255',
            'ifsc'        => 'required|string|max:11',
            'aadhar_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'pan_image'   => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'dl_image'    => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $driverData = [
            'name'     => $request->name,
            'mail'     => $request->mail,
            'contact'  => session('driver_reg_contact'),
            'address'  => $request->address,
            'gender'   => $request->gender,
            'state'    => $request->state,
            'district' => $request->district,
            'pincode'  => $request->pincode,
            'bank'     => $request->bank,
            'ifsc'     => $request->ifsc,
            'status'   => 0, // Pending approval
        ];

        // Handle file uploads
        $documentFields = ['aadhar_image', 'pan_image', 'dl_image'];
        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                $driverData[$field] = Helper::uploadImage($request->file($field), 'drivers/documents');
            }
        }

        $driver = Driver::create($driverData);

        // Notify Admin of New Driver Registration
        \App\Services\FirebaseService::notifyAdmin(
            'driver_registration',
            'New Driver Registration',
            "New driver '{$driver->name}' has registered and is pending approval.",
            ['driver_id' => $driver->id, 'driver_name' => $driver->name]
        );

        // Clear session
        session()->forget(['driver_reg_contact', 'driver_reg_otp', 'driver_otp_expires_at', 'driver_otp_verified']);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Registration submitted successfully! Your account is currently pending approval.',
                'redirect' => route('driver.login')
            ]);
        }

        return redirect()->route('driver.login')->with('success', 'Registration submitted successfully! Your account is currently pending approval.');
    }
}
