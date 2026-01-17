<form method="POST" action="{{ route('forgot.verifyOtp') }}">
    @csrf

    <label>Enter OTP</label>
    <input type="text" name="otp">

    @error('otp')
        <div>{{ $message }}</div>
    @enderror

    <button type="submit">Verify OTP</button>
</form>
