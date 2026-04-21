<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{
    /**
     * Create Razorpay Order
     */

    
    public function createOrder(Request $request)
    {
        // ✅ 1. Validate request properly
       
        $request->validate([
            'total_amount' => 'required|numeric|min:1'
        ]);

        // ✅ 2. Get amount safely
        $amount = (int) $request->total_amount;

        // Razorpay needs paise
        $amountInPaise = $amount * 100;

        // ✅ 3. Initialize Razorpay
        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        // ✅ 4. Create Razorpay order
        $order = $api->order->create([
            'receipt' => 'veg_bowl_' . time(),
            'amount' => $amountInPaise,
            'currency' => 'INR',
            'payment_capture' => 1
        ]);

        // ✅ 5. Send order to payment page
       return view('Vegbowl.payment', [
    'order'          => $order,
    'amount'         => $amount,
    'payment_method' => $request->payment_method ?? 'card'
]);

    }

    /**
     * Payment Success Page
     */
    public function paymentSuccess(Request $request)
    {
        // Optional: verify signature later
        $order = (object) [
            'id'     => $request->razorpay_order_id ?? 'TEMP-' . time(),
            'amount' => $request->amount ?? 0,
            'items'  => []
        ];

        return view('Vegbowl.order-success', compact('order'));
    }
}

