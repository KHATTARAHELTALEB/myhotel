<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAuthController extends Controller
{
    public function showLogin()
    {
        return view('staff.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('staff')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            $staff = Auth::guard('staff')->user();

            // Redirect based on role
            if ($staff->hasRole('Receptionist')) {
                return redirect()->route('staff.reservations');
            } elseif ($staff->hasRole('Housekeeper')) {
                return redirect()->route('staff.rooms');
            }

            return redirect()->route('staff.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('staff')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }
}
