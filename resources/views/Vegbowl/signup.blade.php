@extends('Layouts.app')
@section('title','Vegbowl | Signup')
@section('content')

<div class="register-container">
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">

    <!-- LEFT FORM -->
    <div class="register-form">
        <div class="register-header">
            <div class="icon">
                <img src="{{ asset('img/log.png') }}" alt="login icon">
            </div>

            <h2>Register Your Account</h2>
            <p>Fill in your details to create an account!</p>
        </div>

        <!-- SIGNUP FORM -->
        @if(!session('otp_sent'))
            <form method="POST" action="{{ route('register.sendOtp') }}">
                @csrf

                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror

                <label>Email Id / Phone Number</label>
                <input type="text" name="contact" value="{{ old('contact') }}">
                @error('contact') <small class="text-danger">{{ $message }}</small> @enderror

                <label>Password</label>
                <input type="password" name="password">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror

                <label>Confirm Password</label>
                <input type="password" name="password_confirmation">

                <button type="submit">Send OTP</button>

                <p class="login">
                    Already have an account? <a href="{{ route('user.login') }}">Login</a>
                </p>
            </form>
        @endif

        <!-- OTP FORM -->
        @if(session('otp_sent'))
            <form method="POST" action="{{ route('register.verifyOtp') }}">
                @csrf

                <label>Enter OTP</label>
                <div class="otp-container">
                    @for ($i = 1; $i <= 6; $i++)
                        <input type="text" maxlength="1" class="otp-input" name="otp[]" required>
                    @endfor
                </div>

                @error('otp')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <button type="submit">Verify & Register</button>
            </form>
        @endif
    </div>

    <!-- RIGHT IMAGE -->
    <div class="register-image">
        <img src="{{ asset('img/reg.jpg') }}" alt="Food Image">
    </div>

</div>

@endsection
