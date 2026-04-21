<?php

namespace App\Http\Controllers;
use App\Models\CorporateCatering;
use App\Models\EventCatering;
use Illuminate\Http\Request;

class CateringController extends Controller
{
    
    public function storeCorporate(Request $request)
    {
        $request->validate([
            'names' => 'required|regex:/^[A-Za-z]+$/|max:255',
            'email' => 'nullable|email|required_without:phone',
            'phone' => 'nullable|digits_between:10,15|required_without:email',
            'date' => 'required|date',
            'time' => 'required',
            'price_range' => 'required',
            'quantity' => 'required',
        ]);

        CorporateCatering::create($request->all());

        return back()->with('success', 'Query submitted successfully!');
    }

        public function storeEvent(Request $request)
    {
    
        $request->validate([
     'event_name' => 'required|string|max:255',
    'event_email' => 'nullable|email|required_without:event_phone',
    'event_phone' => 'nullable|string|required_without:event_email',
    'event_type' => 'required|string',
    'event_date' => 'required|date',
    'event_time' => 'required',
    'event_price_range' => 'required|string',
    'event_quantity' => 'required|string',
        ]);

        
        EventCatering::create($request->all());

        return redirect()->back()->with('success', 'Your query has been submitted successfully!');
    }

   
}
