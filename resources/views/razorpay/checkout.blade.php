<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Payment</title>
</head>
<body>

<form action="{{ route('payment.success') }}" method="POST">
    @csrf
    <script
        src="https://checkout.razorpay.com/v1/checkout.js"
        data-key="{{ config('services.razorpay.key') }}"
        data-amount="{{ $order->amount }}"
        data-currency="INR"
        data-order_id="{{ $order->id }}"
        data-buttontext="Pay Now"
        data-name="VegBowl"
        data-description="Food Order Payment"
        data-prefill.name="Customer Name"
        data-prefill.email="customer@email.com"
        data-theme.color="#2f6b1c">
    </script>
</form>

<script>
    document.forms[0].submit();
</script>

</body>
</html>
