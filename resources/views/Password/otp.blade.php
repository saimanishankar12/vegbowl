@component('mail::message')
Password Reset Request
Hello,
You requested a password reset for your Vegbowl account. Use the OTP below to complete the process.
@component('mail::panel')
<h3>{{ $otp }}</h3>
@endcomponent
<h1>This OTP is valid for 10 minutes.</h1>
If you did not request a password reset, please ignore this email.
Thanks,
Vegbowl Team
@endcomponent