<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PasswordResetUser
{
     public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()->getName();
        
        if ($routeName === 'forgot.form') {
            if (!session('user_password_reset_initiated')) {
                return redirect()->route('login')
                    ->with('error', 'Please use Forgot Password from login page');
            }
            return $next($request);
        }
        
        return $next($request);
    }
}
