<?php

namespace App\Http\Controllers;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    
   public function store(Request $request)
{
    $request->validate([
        'news_name'    => 'required|string|max:255',
        'news_contact' => 'required|string',
    ],[
      ' news_name.required'=>"Name is required",
      ' news_name.string'=>"Name should be in characters",
      ' news_name.max'=>"Name maximum length is 255",
      ' news_contact.required'=>"This fieled is required",
      
    ]);

    $contact = $request->news_contact;

    // Check if email or phone
    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
        $email = $contact;
        $phone = null;
    } elseif (preg_match('/^[6-9]\d{9}$/', $contact)) {
        $phone = $contact;
        $email = null;
    } else {
        return back()
            ->withErrors(['contact' => 'Enter a valid Email or Phone number'])
            ->withInput();
    }

    Newsletter::create([
        'news_name'  => $request->news_name,
        'news_email' => $email,
        'phone' => $phone,
    ]);

    return back()->with('success', "Thankyou! $request->name" );
}

}
