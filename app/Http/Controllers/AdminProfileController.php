<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminProfileController extends Controller
{
    /**
     * Show the admin profile page.
     */
    public function index()
    {
        return view('Admin.profile');
    }

    /**
     * Handle the single form — updates name/email AND optionally password.
     */
    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        // Validate personal info (always required)
        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admin_data,email,' . $admin->id],
        ];

        // Only validate password fields if user filled in current_password
        if ($request->filled('current_password')) {
            $rules['current_password']    = ['required'];
            $rules['new_password']        = ['required', 'confirmed', Password::min(6)];
        }

        $request->validate($rules);

        // Update name & email
        $admin->name  = $request->name;
        $admin->email = $request->email;

        // Update password only if current_password was provided
        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $admin->password)) {
                return back()
                    ->withErrors(['current_password' => 'The current password is incorrect.'])
                    ->withInput();
            }
            $admin->password = Hash::make($request->new_password);
        }

        $admin->save();

        return redirect()->route('admin.dashboard')->with('success', 'Profile updated successfully!');
    }
}