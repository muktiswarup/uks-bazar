<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
	{
		$request->validate(
			[
				'email' => 'required|email',
				'password' => 'required|string|min:6',
			],
			[
				'email.required' => 'Email field is required.',
				'email.email' => 'Please enter a valid email address.',
				'password.required' => 'Password field is required.',
				'password.min' => 'Password must be at least 6 characters.',
			]
		);

		// Check email
		$admin = Admin::where('email', $request->email)->first();

		if (!$admin) {
			return back()->withErrors([
				'email' => 'This email is not registered.'
			])->withInput();
		}

		// Check password
		if (!Hash::check($request->password, $admin->password)) {
			return back()->withErrors([
				'password' => 'Incorrect password.'
			])->withInput();
		}

		// Login admin
		Auth::guard('admin')->login($admin, $request->remember);

		return redirect()->route('admin.dashboard');
	}

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

}
