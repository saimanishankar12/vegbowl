<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PasswordResetFlow
{
    public function handle(Request $request, Closure $next)
    {
        $routeName = $request->route()->getName();
        
        // forgot.password route - always accessible
        if ($routeName === 'forgot.password') {
            return $next($request);
        }
        
        // otp.form route - requires forgot_password_email in session
        if ($routeName === 'otp.form') {
            if (!session('forgot_password_email')) {
                return redirect()->route('forgot.password')
                    ->with('error', 'Please enter your email first');
            }
            return $next($request);
        }
        
        // reset.password.form route - requires otp_verified in session
        if ($routeName === 'reset.password.form') {
            if (!session('otp_verified') || !session('forgot_password_email')) {
                return redirect()->route('forgot.password')
                    ->with('error', 'Invalid password reset request. Please start over.');
            }
            return $next($request);
        }
        
        // otp.verify (POST) - also check for email
        if ($routeName === 'otp.verify') {
            if (!session('forgot_password_email')) {
                return redirect()->route('forgot.password')
                    ->with('error', 'Session expired. Please try again.');
            }
            return $next($request);
        }
        
        // reset.password.submit (POST) - check verification
        if ($routeName === 'reset.password.submit') {
            if (!session('otp_verified') || !session('forgot_password_email')) {
                return redirect()->route('forgot.password')
                    ->with('error', 'Unauthorized action.');
            }
            return $next($request);
        }
        
        return $next($request);
    }
}
