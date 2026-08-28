<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        // If already logged in, send straight to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('dashboard.login');
    }

    /**
     * Handle a login attempt.
     */
    public function login(Request $req)
    {
        $credentials = $req->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $req->boolean('remember'))) {
            $req->session()->regenerate();

            // Only users with role = admin are allowed into the dashboard
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('dashboard'));
            }

            // Logged-in but not an admin — kick them back out
            Auth::logout();
            $req->session()->invalidate();
            $req->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'You do not have permission to access the dashboard.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $req)
    {
        Auth::logout();

        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route('login');
    }
}
