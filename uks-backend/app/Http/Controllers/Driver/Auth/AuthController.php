<?php

namespace App\Http\Controllers\Driver\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Driver;
use App\Services\SMSService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::guard('driver')->check()) {
            return redirect()->route('driver.dashboard');
        }
        return view('driver.auth.login');
    }

    /**
     * Step 1: Send OTP to driver's registered mobile number.
     */
    public function sendLoginOtp(Request $request)
    {
        $request->validate([
            'contact' => 'required|digits:10',
        ], [
            'contact.required' => 'Mobile number is required.',
            'contact.digits'   => 'Please enter a valid 10-digit mobile number.',
        ]);

        $driver = Driver::where('contact', $request->contact)->first();

        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'This mobile number is not registered.']);
        }

        // Check if status is approved
        if ($driver->status == 0) {
            return response()->json(['success' => false, 'message' => 'Your account is not yet approved. Please contact admin.']);
        }

        $otp = rand(1000, 9999);

        $smsService = new SMSService();
        $smsService->sendOtp($request->contact, $otp);

        // Store OTP in session
        session([
            'driver_login_contact'    => $request->contact,
            'driver_login_otp'        => $otp,
            'driver_login_otp_expires' => Carbon::now()->addMinutes(10),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully to your registered mobile number!',
        ]);
    }

    /**
     * Step 2: Verify OTP and log the driver in.
     */
    public function verifyLoginOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:4',
        ], [
            'otp.required' => 'OTP is required.',
            'otp.digits'   => 'Enter a valid 4-digit OTP.',
        ]);

        $storedOtp  = session('driver_login_otp');
        $expiresAt  = session('driver_login_otp_expires');
        $contact    = session('driver_login_contact');

        if (!$storedOtp || Carbon::now()->greaterThan($expiresAt)) {
            return response()->json(['success' => false, 'message' => 'OTP has expired. Please request a new one.']);
        }

        if ($request->otp != $storedOtp) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP. Please try again.']);
        }

        // Find and login the driver
        $driver = Driver::where('contact', $contact)->first();

        if (!$driver) {
            return response()->json(['success' => false, 'message' => 'Driver not found.']);
        }

        // Clear login OTP session
        session()->forget(['driver_login_contact', 'driver_login_otp', 'driver_login_otp_expires']);

        Auth::guard('driver')->login($driver, true);

        return response()->json([
            'success'  => true,
            'message'  => 'Login successful!',
            'redirect' => route('driver.dashboard'),
        ]);
    }

    public function logout()
    {
        Auth::guard('driver')->logout();
        return redirect()->route('driver.login');
    }
}
