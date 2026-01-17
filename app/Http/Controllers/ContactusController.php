<?php

namespace App\Http\Controllers;
use App\Models\Contactus;
use Illuminate\Http\Request;

class ContactusController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|min:3|max:100',
            'email'     => 'required|email',
            'message'   => 'required|min:10',
        ],[
            'full_name.required'=>"Name is required",
            'full_name.min'=>"Name should be minimum 3 characters",
            'full_name.max'=>"Name maximum length should be 100 characters",
            'email.required'=>"Email is required",
            'email.email'=>"Enter a valid a email id",
            'message.required'=>"Message is required",
            'message.min'=>"Message should be minimum 10 characters"
        ]);

        Contactus::create([
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'message'   => $request->message,
        ]);

        return back()->with('success', "Thankyou! $request->full_name,Your message has been submitted successfully!");
    }
}
