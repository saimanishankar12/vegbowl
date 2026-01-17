<form method="POST" action="{{ route('forgot.sendOtp') }}">
    @csrf

    <label>New Password</label>
    <input type="password" name="password">

    <label>Confirm Password</label>
    <input type="password" name="password_confirmation">

    @error('password')
        <div>{{ $message }}</div>
    @enderror

    <button type="submit">Send OTP</button>
</form>
