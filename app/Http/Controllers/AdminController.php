<?php

namespace App\Http\Controllers;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin;
use App\Models\Contactus;
use App\Models\Newsletter;
use App\Models\Registration;
use App\Models\EventCatering;
use App\Models\CorporateCatering;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class AdminController extends Controller
{
    public function getAdminRegister()
    {
        return view('Admin.register');
    }

    public function adminSendOtp(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'contact' => 'required|string|unique:admin_data,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        session(['admin_otp' => $otp, 'admin_otp_sent' => true]);
        session(['admin_register_data' => [
            'name' => $validated['name'],
            'contact' => $validated['contact'],
            'password' => bcrypt($validated['password']),
        ]]);

        $this->sendAdminOtpViaEmail($validated['contact'], $otp);

        return redirect()->route('admin-register')->with('admin_otp_sent', true);
    }

    public function adminVerifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|array|size:6',
        ]);

        $enteredOtp = implode('', $request->otp);
        $storedOtp = session('admin_otp');

        if ($enteredOtp != $storedOtp) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        $registerData = session('admin_register_data'); 
        Admin::create([
            'name' => $registerData['name'],
            'contact' => $registerData['contact'],
            'email' => $registerData['contact'],
            'password' => $registerData['password'],
        ]);

        session()->forget(['admin_otp', 'admin_otp_sent', 'admin_register_data']);

        return redirect()->route('admin-success-msg');
    }

    private function sendAdminOtpViaEmail($email, $otp)
    {
        Mail::raw("Your OTP is: $otp", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Your Registration OTP');
        });
    }



    public function getSuccessMsg()
    {
        return view('Admin.success-msg');
    }


     public function getLogin()
    {
        return view('Admin.login');
    }
    
    
public function adminLogin(Request $request)
{
    
    // $request->validate([
    //     'email' => 'required|email',
    //     'password' => 'required|min:6',
    // ]);

   
    // $admin = Admin::where('email', $request->email)->first();

    // if (!$admin) {
    //     return back()->withErrors([
    //         'email' => 'Email not registered'
    //     ])->withInput();
    // }


    // if (!Hash::check($request->password, $admin->password)) {
    //     return back()->withErrors([
    //         'password' => 'Incorrect password'
    //     ])->withInput();
    // }

   
    // session(['admin_id' => $admin->id]);

    
    // return redirect()->route('admin.dashboard');



     $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'login' => 'Invalid email or password',
    ])->withInput();




}


      public function showForgotPasswordForm()
    {


    
        return view('Admin.forgot-password');
    }

   

    
public function sendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $user = Admin::where('email', $request->email)->first();

    if (!$user) {
        return back()->with('error', 'Email not registered')->withInput();
    }

    // 6-digit OTP
    $otp = rand(100000, 999999);

    // Save OTP and expiry in session
    session([
        'forgot_password_email' => $user->email,
        'forgot_password_otp' => $otp,
        'forgot_password_otp_expiry' => Carbon::now()->addMinutes(5)
    ]);

    // Send OTP email using your Mailable
    Mail::to($user->email)->send(new SendOtpMail($otp));

    return redirect()->route('otp.form')->with('success', 'OTP sent to your email.');
}

    // Show OTP form
    public function showOtpForm() {
        return view('Admin.otp-form');
    }

    // Verify OTP
    public function verifyOtp(Request $request) {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $otp = session('forgot_password_otp');
        $expiry = session('forgot_password_otp_expiry');

        if (!$otp || !$expiry || Carbon::now()->gt($expiry)) {
            return redirect()->route('forgot.password')->with('error', 'OTP expired. Try again.');
        }

        if ($request->otp != $otp) {
            return back()->with('error', 'Incorrect OTP.');
        }

        // OTP correct → allow password reset
        session(['otp_verified' => true]);
        return redirect()->route('reset.password.form');
    }

    // Show reset password form
    public function showResetPasswordForm() {
        if (!session('otp_verified')) {
            return redirect()->route('forgot.password')->with('error', 'Please verify OTP first.');
        }
        return view('Admin.reset-password');
    }

    // Reset password
    public function resetPassword(Request $request) {
        if (!session('otp_verified') || !session('forgot_password_email')) {
            return redirect()->route('forgot.password')->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Admin::where('email', session('forgot_password_email'))->first();

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear sessions
        session()->forget(['forgot_password_email','forgot_password_otp','forgot_password_otp_expiry','otp_verified']);

        return redirect()->route('login')->with('success', 'Password updated successfully. You can login now.');
    }


    public function dashboard()
    {
          $contactCount = Contactus::count();
    $newsletterCount = Newsletter::count();
    $userCount = Registration::count();
    $eventCateringCount = EventCatering::count();
    $corporateCateringCount = CorporateCatering::count();

    return view('Admin.dashboard-charts', compact(
        'contactCount',
        'newsletterCount',
        'userCount',
        'eventCateringCount',
        'corporateCateringCount'
    ));
        //return view('Admin.dashboard');
    }



    public function logout(Request $request)
    {
    Auth::guard('web')->logout(); // or Auth::logout() if default guard

    $request->session()->invalidate(); // invalidate session
    $request->session()->regenerateToken(); // regenerate CSRF token

    return redirect()->route('login'); // redirect to login page
    }

public function profile()
{
    $admin = auth('admin')->user();
    return view('Admin.profile', compact('admin'));
}

public function updateProfile(Request $request)
{
    $admin = auth('admin')->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'nullable|min:6'
    ]);

    $admin->name = $request->name;
    $admin->email = $request->email;

    if ($request->filled('password')) {
        $admin->password = bcrypt($request->password);
    }

    $admin->save();

    return back()->with('success', 'Profile updated successfully!');
}
    
}