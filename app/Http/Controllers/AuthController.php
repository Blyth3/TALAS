<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Traits\LogsActivity;

class AuthController extends Controller
{
    use LogsActivity;
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // Additional check to prevent authenticated users from accessing login
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role === 'admin') {
                return redirect()->route('users.index');
            } else {
                return redirect()->route('dashboard');
            }
        }
        
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        // Additional check to prevent authenticated users from logging in again
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role === 'admin') {
                return redirect()->route('users.index');
            } else {
                return redirect()->route('dashboard');
            }
        }

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'terms_accepted' => ['required', 'accepted'],
        ], [
            'terms_accepted.required' => 'You must accept the Terms of Service and End-User Agreement to continue.',
            'terms_accepted.accepted' => 'You must accept the Terms of Service and End-User Agreement to continue.',
        ]);

        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Record terms acceptance
            $user = Auth::user();
            if (!$user->terms_accepted_at) {
                $user->update(['terms_accepted_at' => now()]);
            }

            // Log login activity
            self::logLogin();

            // Redirect based on user role
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/users');
            } else {
                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        // Log logout activity before logging out
        self::logLogout();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    /**
     * Show the terms and agreement page.
     */
    public function showTerms()
    {
        return view('auth.terms');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Simple password reset - just email and new password.
     */
    public function simpleReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        // Update the user's password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Your password has been reset successfully. Please log in with your new password.');
    }

}
