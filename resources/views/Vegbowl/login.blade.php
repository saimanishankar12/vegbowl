@extends('Layouts.app')
@section('title','Vegbowl | Login')
@section('content')
    <div class="login-container">
<link rel="stylesheet" href="{{asset('css/login.css')}}">
        <!-- LEFT SIDE -->
        <div class="login-box animate-fade-up">
            {{-- MESSAGES (Always show) --}}
            @if (session('register-msg'))
               <h3 class="text-success">
               {{ session('register-msg') }}
              </h3>
            @endif
            @if(session('password-success'))
                <h3 class="text-success">
                {{ session('password-success') }}
                </h3>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                {{ session('error') }}
                </div>
            @endif

            <!-- LOGIN FORM -->
            <div id="loginForm" style="display: {{ session('showForgotEmail') || session('showNewPassword') || session('showOtp') ? 'none' : 'block' }};">
                <form method="POST" action="{{ route('login.submit') }}">
                    <div class="login-header animate-fade-up delay-1" style="width: 100%; text-align: center;">
                        <div class="icon">
                            <img src="img/log.png" alt="login icon">
                        </div>
                        <h2>Login to your Account</h2>
                        <p>Enter Your Registered Email Address and Password to Login!</p>
                        <br>
                    </div>
                    @csrf
                    <div class="animate-fade-up delay-2">
                        <label>Email / Phone Number</label>
                        <input
                            type="text"
                            name="login"
                            placeholder="sampledemo@domain.com"
                            required
                        >
                    </div>
                    <div class="animate-fade-up delay-3">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                        >
                    </div>
                    <div class="options animate-fade-up delay-4">
                        <label class="remember">
                            <input type="checkbox" name="remember">
                            <span class="checkmark"></span>
                            Remember Me
                        </label>
                        <a href="javascript:void(0)" onclick="showForgot()" class="forgot">Forgot Password ?</a>
                    </div>
                    <button type="submit" class="animate-fade-up delay-5">
                        Login
                    </button>
                </form>
                <p class="signup animate-fade-up delay-5">
                    Don't have an account? <a href="{{route('signup')}}">Sign up</a>
                </p>
            </div>

            <!-- FORGOT EMAIL FORM -->
            <div id="forgotEmailForm" style="display: {{ session('showForgotEmail') ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('forgot.checkEmail') }}">
                    <div class="login-header animate-fade-up delay-1" style="width: 100%; text-align: center;">
                        <div class="icon">
                            <img src="img/log.png" alt="login icon">
                        </div>
                        <h2>Forgot Password</h2>
                        <p>Enter your registered email to continue</p>
                        <br>
                    </div>
                    @csrf
                    <div class="animate-fade-up delay-2">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Registered email" required value="{{ session('forgot_email') }}">
                    </div>
                    <button type="submit" class="animate-fade-up delay-5">
                        Continue
                    </button>
                </form>
                <p class="signup animate-fade-up delay-5">
                    <a href="javascript:void(0)" onclick="showLogin()">Back to Login</a>
                </p>
            </div>

            <!-- NEW PASSWORD FORM -->
            <div id="newPasswordForm" style="display: {{ session('showNewPassword') ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('forgot.sendOtp') }}">
                    <div class="login-header animate-fade-up delay-1" style="width: 100%; text-align: center;">
                        <div class="icon">
                            <img src="img/log.png" alt="login icon">
                        </div>
                        <h2>Set New Password</h2>
                        <p>Enter your new password</p>
                        <br>
                    </div>
                    @csrf
                    <div class="animate-fade-up delay-2">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="New Password" required>
                    </div>
                    <div class="animate-fade-up delay-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" class="animate-fade-up delay-5">
                        Continue
                    </button>
                </form>
                <p class="signup animate-fade-up delay-5">
                    <a href="javascript:void(0)" onclick="showLogin()">Back to Login</a>
                </p>
            </div>

            <!-- OTP FORM -->
            <div id="otpForm" style="display: {{ session('showOtp') ? 'block' : 'none' }};">
                <form method="POST" action="{{ route('forgot.verifyOtp') }}">
                    <div class="login-header animate-fade-up delay-1" style="width: 100%; text-align: center;">
                        <div class="icon">
                            <img src="img/log.png" alt="login icon">
                        </div>
                        <h2>Verify OTP</h2>
                        <p>Enter the OTP sent to your email: <strong>{{ session('forgot_email') }}</strong></p>
                        <br>
                    </div>
                    @csrf
                    <div class="animate-fade-up delay-2">
                        <label>OTP</label>
                        <input type="text" name="otp" placeholder="Enter OTP" required maxlength="6">
                    </div>
                    <button type="submit" class="animate-fade-up delay-5">
                        Verify & Change Password
                    </button>
                </form>
                <p class="signup animate-fade-up delay-5">
                    <a href="javascript:void(0)" onclick="showLogin()">Back to Login</a>
                </p>
            </div>

        </div>
        <!-- RIGHT SIDE IMAGE -->
        <div class="image-box animate-fade-right">
            <img src="img/lo.jpg" alt="Food Image">
        </div>
    </div>

    <script>
        function showForgot() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('forgotEmailForm').style.display = 'block';
            document.getElementById('newPasswordForm').style.display = 'none';
            document.getElementById('otpForm').style.display = 'none';
        }

        function showLogin() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('forgotEmailForm').style.display = 'none';
            document.getElementById('newPasswordForm').style.display = 'none';
            document.getElementById('otpForm').style.display = 'none';
        }
    </script>
@endsection