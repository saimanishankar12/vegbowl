<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;
use App\Models\Registration;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3',
            'contact' => [
                'required',
                function ($attr, $value, $fail) {
                    if (
                        !filter_var($value, FILTER_VALIDATE_EMAIL) &&
                        !preg_match('/^[6-9]\d{9}$/', $value)
                    ) {
                        $fail('Enter a valid email or mobile number');
                    }
                }
            ],
            'password' => 'required|min:8|confirmed',
        ]);

        // Check if email already exists
        if (filter_var($request->contact, FILTER_VALIDATE_EMAIL) && 
            \App\Models\Registration::where('email', $request->contact)->exists()) {
            return back()
                ->withErrors(['contact' => 'Email already registered'])
                ->withInput();
        }

        // Check if mobile already exists
        if (preg_match('/^[6-9]\d{9}$/', $request->contact) &&
            \App\Models\Registration::where('mobile', $request->contact)->exists()) {
            return back()
                ->withErrors(['contact' => 'Mobile number already registered'])
                ->withInput();
        }

        // Generate OTP
        $otp = rand(100000, 999999);

        // Store registration data in session
        session([
            'register_data' => [
                'name' => $request->name,
                'contact' => $request->contact,
                'password' => Hash::make($request->password),
                'otp' => $otp,
                'otp_time' => now(),
            ]
        ]);

        if (filter_var($request->contact, FILTER_VALIDATE_EMAIL)) {
            Mail::to($request->contact)->send(new SendOtpMail($otp));
        }

        return redirect()->back()->with('otp_sent', true);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|array|size:6',
            'otp.*' => 'numeric'
        ]);

        $enteredOtp = implode('', $request->otp);
        $data = session('register_data');

        if (!$data) {
            return back()->withErrors(['otp' => 'OTP expired. Please resend OTP']);
        }

        if (now()->diffInMinutes($data['otp_time']) > 10) {
            session()->forget('register_data');
            return back()->withErrors(['otp' => 'OTP expired']);
        }

        if ($enteredOtp != $data['otp']) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        Registration::create([
            'name' => $data['name'],
            'email' => filter_var($data['contact'], FILTER_VALIDATE_EMAIL)
                        ? $data['contact']
                        : null,
            'mobile' => preg_match('/^[6-9]\d{9}$/', $data['contact'])
                        ? $data['contact']
                        : null,
            'password' => $data['password'],
        ]);

        session()->forget('register_data');

        return redirect()->route('user.login')
            ->with('register-msg', 'Thank you ' . $data['name'] . ' for registration');
    }


// ---------------------------------------------------
    //   public function login(Request $request)
    //   {
        
    //     auth()->login($user, $request->remember);
    //    return redirect()->intended(route('menu'));
    //   }

// --------------------------------------------

public function login(Request $request)  
{
    $request->validate([
        'login' => 'required',
        'password' => 'required|min:6',
    ]);

    $user = Registration::where('email', $request->login)
                ->orWhere('mobile', $request->login)
                ->first();

    if (!$user) {
        return back()->withErrors([
            'login_error' => 'Account does not exist'
        ])->withInput();
    }

    if (!Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            'login_error' => 'Invalid password'
        ])->withInput();
    }

    auth()->login($user, $request->remember);

    return redirect()->intended(route('menu'));
}

    // public function login(Request $request)  
    // {
    //     $request->validate([
    //         'login' => 'required',
    //         'password' => 'required|min:6',
    //     ]);

    //     $user = Registration::where('email', $request->login)
    //                 ->orWhere('mobile', $request->login)
    //                 ->first();

    //     if (!$user) {
    //         return back()->withErrors([
    //             'login_error' => 'Account does not exist'
    //         ])->withInput();
    //     }

    //     if (!Hash::check($request->password, $user->password)) {
    //         return back()->withErrors([
    //             'login_error' => 'Invalid password'
    //         ])->withInput();
    //     }

    //     auth()->login($user, $request->remember);

    //     return redirect()->intended(route('menu'));
    // }

    // ===== FORGOT PASSWORD FLOW =====

    public function forgotPasswordForm()
    {
        return view('Vegbowl.login');
    }

    // STEP 1: Check if email exists
    public function checkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = Registration::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email not registered']);
        }

        // Store email in session
        session(['forgot_email' => $request->email]);

        // Show new password form
        return redirect()->route('user.login')->with('showNewPassword', true);
    }

    // STEP 2: Validate password and send OTP
    public function sendForgotOtp(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed'
        ]);

        $email = session('forgot_email');

        if (!$email) {
            return redirect()->route('user.login')->with('error', 'Session expired. Please try again.');
        }

        // Generate OTP
        $otp = random_int(100000, 999999);

        // Store OTP and password in session
        session([
            'forgot_new_password' => Hash::make($request->password),
            'forgot_otp' => $otp,
            'otp_attempts' => 0
        ]);

        // Send OTP email using the same Mailable class
        try {
            Mail::to($email)->send(new SendOtpMail($otp));
        } catch (\Exception $e) {
            \Log::error('Failed to send OTP: ' . $e->getMessage());
            return redirect()->route('user.login')->with('error', 'Failed to send OTP. Please try again.');
        }

        // Show OTP form
        return redirect()->route('user.login')->with('showOtp', true);
    }

    // STEP 3: Verify OTP and update password
    public function verifyForgotOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        $storedOtp = session('forgot_otp');
        $email = session('forgot_email');
        $newPassword = session('forgot_new_password');
        $attempts = session('otp_attempts', 0);

        // Check if session data exists
        if (!$email || !$storedOtp || !$newPassword) {
            return redirect()->route('user.login')->with('error', 'Session expired. Please start over.');
        }

        // Check OTP attempts (max 3)user.
        if ($attempts >= 3) {
            session()->forget(['forgot_otp', 'forgot_email', 'forgot_new_password', 'otp_attempts']);
            return redirect()->route('user.login')->with('error', 'Too many OTP attempts. Please start over.');
        }

        // Verify OTP
        if ((int)$request->otp !== (int)$storedOtp) {
            session(['otp_attempts' => $attempts + 1]);
            return redirect()->route('user.login')
                ->with('showOtp', true)
                ->with('error', 'Invalid OTP. Attempt ' . ($attempts + 1) . ' of 3.');
        }

        // OTP is correct - Update password in database
        $user = Registration::where('email', $email)->first();

        if (!$user) {
            session()->forget(['forgot_otp', 'forgot_email', 'forgot_new_password', 'otp_attempts']);
            return redirect()->route('user.login')->with('error', 'User not found.');
        }

        // Update password
        $user->update(['password' => $newPassword]);

        // Clear session data
        session()->forget(['forgot_otp', 'forgot_email', 'forgot_new_password', 'otp_attempts']);

        return redirect()->route('user.login')->with('password-success', 'Password changed successfully. Please login with your new password.');
    }
}