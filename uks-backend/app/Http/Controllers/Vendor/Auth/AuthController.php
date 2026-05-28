<?php

namespace App\Http\Controllers\Vendor\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::guard('vendor')->check()) {
            return redirect()->route('vendor.dashboard');
        }
        return view('vendor.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(
            [
                'mail' => 'required|email',
                'password' => 'required|string|min:6',
            ],
            [
                'mail.required' => 'Email field is required.',
                'mail.email' => 'Please enter a valid email address.',
                'password.required' => 'Password field is required.',
                'password.min' => 'Password must be at least 6 characters.',
            ]
        );

        // Check mail
        $vendor = Vendor::where('mail', $request->mail)->first();

        if (!$vendor) {
            return back()->withErrors([
                'mail' => 'This email is not registered.'
            ])->withInput();
        }

        // Check password
        $isCorrect = false;
        try {
            $isCorrect = Hash::check($request->password, $vendor->password);
        } catch (\RuntimeException $e) {
            // Handle cases where the stored password is not a valid Bcrypt hash (e.g., plain text or legacy)
            if ($request->password === $vendor->password) {
                $isCorrect = true;
                // Automatically upgrade the password hash for future logins
                $vendor->password = Hash::make($request->password);
                $vendor->save();
            }
        }

        if (!$isCorrect) {
            return back()->withErrors([
                'password' => 'Incorrect password.'
            ])->withInput();
        }

        // Check if status is approved
        if ($vendor->status == 0) {
            return back()->with('unapproved', 'Your registration status is not approved yet. Please wait for admin verification or contact support.')->withInput();
        }

        // Login vendor
        Auth::guard('vendor')->login($vendor, $request->remember);

        return redirect()->route('vendor.dashboard');
    }

    public function logout()
    {
        Auth::guard('vendor')->logout();
        return redirect()->route('vendor.login');
    }
}
