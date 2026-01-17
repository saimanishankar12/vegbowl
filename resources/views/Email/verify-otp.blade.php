<form method="POST" action="{{ route('register.verifyOtp') }}">
    @csrf

    <label>Enter OTP</label>
    <div class="otp-container">
        @for ($i = 1; $i <= 6; $i++)
            <input type="text" maxlength="1" class="otp-input" name="otp[]">
        @endfor
    </div>

    @error('otp') <small class="text-danger">{{ $message }}</small> @enderror

    <button type="submit">Verify & Register</button>
</form>