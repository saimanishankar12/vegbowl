@extends('Layouts.app')

@section('title','Vegbowl | Payment')

@section('content')

<div class="container text-center py-5">
    <h2>Redirecting to secure payment...</h2>
    <p>Please do not refresh the page.</p>
</div>

{{-- Razorpay Checkout --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    var method = "{{ $payment_method }}";

    var options = {
        key: "{{ config('services.razorpay.key') }}",

        // ✅ Razorpay needs PAISE
        amount: "{{ $order->amount }}",

        currency: "INR",
        name: "VegBowl",
        description: "Meal Order",
        order_id: "{{ $order->id }}",

        handler: function (response) {
            window.location.href =
                "{{ route('payment.success') }}" +
                "?razorpay_payment_id=" + response.razorpay_payment_id +
                "&razorpay_order_id=" + response.razorpay_order_id +
                "&razorpay_signature=" + response.razorpay_signature;
        },

        method: {
            card: method === 'card',
            upi: method === 'upi',
            wallet: method === 'wallet',
            netbanking: false
        },

        theme: {
            color: "#2f6b1f"
        }
    };

    var rzp = new Razorpay(options);
    rzp.open();
</script>

@endsection
