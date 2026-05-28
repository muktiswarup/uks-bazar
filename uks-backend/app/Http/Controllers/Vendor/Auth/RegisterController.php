<?php

namespace App\Http\Controllers\Vendor\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Services\SMSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Pincode;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('vendor.auth.register');
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contact' => 'required|digits:10',
            'category' => 'required|in:Restaurant,Grocery'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        // Check if contact already exists
        if (Vendor::where('contact', $request->contact)->exists()) {
            return response()->json(['success' => false, 'message' => 'Mobile number already registered.']);
        }

        $otp = rand(1000, 9999);

        $smsService = new SMSService();
        $data = $smsService->sendOtp($request->contact, $otp);

        // Store OTP in session
        session([
            'registration_contact' => $request->contact,
            'registration_category' => $request->category,
            'registration_otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10)
        ]);

        return response()->json([
            'success' => true,
            // 'debug_otp'=>$otp,
            'message' => 'OTP sent successfully to your mobile!',
            'api_response' => $data // Adding this to see if the gateway returns an error
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:4']);

        $storedOtp = session('registration_otp');
        $expiresAt = session('otp_expires_at');

        if (!$storedOtp || Carbon::now()->greaterThan($expiresAt)) {
            return response()->json(['success' => false, 'message' => 'OTP expired. Please resend.']);
        }

        if ($request->otp == $storedOtp) {
            session(['otp_verified' => true]);
            return response()->json(['success' => true, 'message' => 'OTP verified successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid OTP.']);
    }

    public function register(Request $request)
    {
        if (!session('otp_verified')) {
            return back()->with('error', 'Please verify your mobile number first.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mail' => 'required|email|unique:vendors,mail',
            'shop' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
            'address' => 'required|string',
            'gender' => 'required|in:Male,Female,Other',
            'state' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'pincode' => 'required|digits:6',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'gst' => 'required|string|max:15',
            'bank' => 'required|string|max:255',
            'ifsc' => 'required|string|max:11',
            'aadhar_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'pan_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'license_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gst_doc' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if pincode is serviceable
        if (!Pincode::where('pincode', $request->pincode)->where('is_serviceable', 1)->exists()) {
            return back()->withInput()->with('error', 'This location is not currently serviceable for vendors. Please provide a valid pincode from Odisha.');
        }

        $vendorData = [
            'name' => $request->name,
            'mail' => $request->mail,
            'contact' => session('registration_contact'),
            'category' => session('registration_category'),
            'shop' => $request->shop,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'state' => $request->state,
            'district' => $request->district,
            'pincode' => $request->pincode,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'country' => 'India',
            'gst' => $request->gst,
            'bank' => $request->bank,
            'ifsc' => $request->ifsc,
            'status' => 0,
            'available' => 1
        ];

        // Handle file uploads
        $documentFields = ['aadhar_image', 'pan_image', 'license_image', 'gst_doc'];
        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                $vendorData[$field] = Helper::uploadImage($request->file($field), 'vendors/documents');
            }
        }

        $vendor = Vendor::create($vendorData);

        // Notify Admin of New Vendor Registration
        \App\Services\FirebaseService::notifyAdmin(
            'vendor_registration',
            'New Vendor Registration',
            "New vendor '{$vendor->shop}' has registered and is pending approval.",
            ['vendor_id' => $vendor->id, 'shop_name' => $vendor->shop]
        );

        // Clear session
        session()->forget(['registration_contact', 'registration_category', 'registration_otp', 'otp_expires_at', 'otp_verified']);

        return redirect()->route('vendor.login')->with('success', 'Registration submitted successfully! Your account is currently pending approval. Please wait for the admin to verify your details.');
    }
}
