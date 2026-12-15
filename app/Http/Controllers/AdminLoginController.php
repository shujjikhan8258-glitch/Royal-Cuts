<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    // Show Login Page
    public function showLogin()
    {
        if (session()->has('admin_logged_in')) {
            return redirect('/admin');
        }

        return view('admin.login');
    }

    // Check Login Details
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $adminEmail = 'admin@royalcuts.com';
        $adminPassword = 'Royal@123';

        if (
            $request->email === $adminEmail &&
            Hash::check($request->password, Hash::make($adminPassword))
        ) {
            $request->session()->regenerate();

            session(['admin_logged_in' => true]);

            return redirect('/admin')->with(
                'success',
                'Welcome to Royal Cuts Admin Dashboard!'
            );
        }

        return back()->withErrors([
            'email' => 'Invalid email or password!',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget('admin_logged_in');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
