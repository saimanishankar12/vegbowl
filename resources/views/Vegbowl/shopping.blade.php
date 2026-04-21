@extends('Layouts.app')
@section('title','Vegbowl | Cart')
@section('content')

@php
    $cart = session('cart');
     $price = $cart['amount'] ?? 0;
@endphp

<link rel="stylesheet" href="{{asset('css/shopping.css')}}">

<div class="container-fluid p-0">
<div class="container custom-container">
<div class="row g-4">

<!-- ================= LEFT SIDE ================= -->
<div class="col-lg-8">
<div class="shopping-cart-left-container">

<!-- Breadcrumb -->
<div class="breadcrumb-row">
    <div class="breadcrumb">
        <a href="{{route('home')}}" class="home">Home</a>
        <img src="img/arrow.gif" class="arrow">
        <span class="current">Shopping Cart</span>
    </div>
    <a href="{{route('meals')}}" class="btn-outline">Continue Shopping</a>
</div>

<div class="cart-scroll">

<!-- Header -->
<div class="shopping-cart-header">
    <h1 class="shopping-cart-title">Your Shopping Cart</h1>
    <p class="shopping-cart-subtitle">
        Make sure everything looks right before checkout.
    </p>
</div>

<!-- ================= CART ITEMS ================= -->
<div class="shopping-cart-items">

{{-- MONTHLY --}}
@if($cart && $cart['plan_key'] === 'monthly')
<div class="shopping-cart-item">
    <img src="img/month.jpg">
    <div class="shopping-cart-details">
        <h3>{{ $cart['plan_label'] }} Meals</h3>

        <p>
            @foreach($cart['items'] as $week => $days)
                <strong>{{ $week }}</strong><br>
                @foreach($days as $day => $items)
                    <!-- @if(!in_array($day, ['Sat','Sun']))
                        {{ $day }} : {{ implode(' | ', $items) }}<br>
                    @endif -->
                    @if(!in_array($day, ['Sat','Sun']))
    @php
        $items = array_filter($items, function ($item) {
            return !preg_match('/^\d{4}-\d{2}-\d{2}$/', $item);
        });
    @endphp
    {{ $day }} : {{ implode(' | ', $items) }}<br>
@endif

                @endforeach
            @endforeach
        </p>

        <div class="actions">
            <div class="qty">
                <button class="qty-btn">-</button>
                <span class="qty-value">1</span>
                <button class="qty-btn">+</button>
            </div>
            <img src="img/delete.jpg" class="action-btn">
            <span class="action-text">Remove</span>
        </div>
    </div>

    <div class="price">
        <span class="price-top">₹{{ $cart['price'] }}</span>
        <span class="price-bottom">₹{{ number_format($cart['price'],2) }}</span>
    </div>
</div>
@endif

{{-- WEEKLY --}}
@if($cart && $cart['plan_key'] === 'weekly')
<div class="shopping-cart-item">
    <img src="img/week.jpg">
    <div class="shopping-cart-details">
        <h3>{{ $cart['plan_label'] }} Meals</h3>

        <p>
            @foreach($cart['items'] as $week => $days)
                <strong>{{ $week }}</strong><br>
                @foreach($days as $day => $items)
                    <!-- @if(!in_array($day, ['Sat','Sun']))
                        {{ $day }} : {{ implode(' | ', $items) }}<br>
                    @endif -->
                    @if(!in_array($day, ['Sat','Sun']))
    @php
        $items = array_filter($items, function ($item) {
            return !preg_match('/^\d{4}-\d{2}-\d{2}$/', $item);
        });
    @endphp
    {{ $day }} : {{ implode(' | ', $items) }}<br>
@endif

                @endforeach
            @endforeach
        </p>

        <div class="actions">
            <div class="qty">
                <button class="qty-btn">-</button>
                <span class="qty-value">1</span>
                <button class="qty-btn">+</button>
            </div>
            <img src="img/delete.jpg" class="action-btn">
            <span class="action-text">Remove</span>
        </div>
    </div>

    <div class="price">
        <span class="price-top">₹{{ $cart['price'] }}</span>
        <span class="price-bottom">₹{{ number_format($cart['price'],2) }}</span>
    </div>
</div>
@endif

{{-- OLD PEOPLE --}}
@if($cart && $cart['plan_key'] === 'old_people')
<div class="shopping-cart-item">
    <img src="img/month.jpg">
    <div class="shopping-cart-details">
        <h3>{{ $cart['plan_label'] }} Meals</h3>

        <p>
            @foreach($cart['items'] as $week => $days)
                <strong>{{ $week }}</strong><br>
                @foreach($days as $day => $items)
                    <!-- @if(!in_array($day, ['Sat','Sun']))
                        {{ $day }} : {{ implode(' | ', $items) }}<br>
                    @endif -->
                    @if(!in_array($day, ['Sat','Sun']))
    @php
        $items = array_filter($items, function ($item) {
            return !preg_match('/^\d{4}-\d{2}-\d{2}$/', $item);
        });
    @endphp
    {{ $day }} : {{ implode(' | ', $items) }}<br>
@endif

                @endforeach
            @endforeach
        </p>

        <div class="actions">
            <div class="qty">
                <button class="qty-btn">-</button>
                <span class="qty-value">1</span>
                <button class="qty-btn">+</button>
            </div>
            <img src="img/delete.jpg" class="action-btn">
            <span class="action-text">Remove</span>
        </div>ve
    </div>

    <div class="price">
        <span class="price-top">₹{{ $cart['price'] }}</span>
        <span class="price-bottom">₹{{ number_format($cart['price'],2) }}</span>
    </div>
</div>
@endif

{{-- SNACKS --}}
@if($cart && $cart['plan_key'] === 'snacks')
<div class="shopping-cart-item">
    <img src="img/month.jpg">
    <div class="shopping-cart-details">
        <h3>{{ $cart['plan_label'] }} Meals</h3>

        <p>
            @foreach($cart['items'] as $week => $days)
                <strong>{{ $week }}</strong><br>
                @foreach($days as $day => $items)
                    <!-- @if(!in_array($day, ['Sat','Sun']))
                        {{ $day }} : {{ implode(' | ', $items) }}<br>
                    @endif -->
                    @if(!in_array($day, ['Sat','Sun']))
    @php
        $items = array_filter($items, function ($item) {
            return !preg_match('/^\d{4}-\d{2}-\d{2}$/', $item);
        });
    @endphp
    {{ $day }} : {{ implode(' | ', $items) }}<br>
@endif

                @endforeach
            @endforeach
        </p>

        <div class="actions">
            <div class="qty">
                <button class="qty-btn">-</button>
                <span class="qty-value">1</span>
                <button class="qty-btn">+</button>
            </div>
            <img src="img/delete.jpg" class="action-btn">
            <span class="action-text">Remove</span>
        </div>
    </div>

    <div class="price">
        <span class="price-top">₹{{ $cart['price'] }}</span>
        <span class="price-bottom">₹{{ number_format($cart['price'],2) }}</span>
    </div>
</div>
@endif

</div>
</div>

<!-- Footer -->
<div class="shopping-cart-footer">
    <button class="btn-dark">Save Cart</button>
    <a href="#" class="clear">Clear</a>
</div>

</div>

<!-- ================= ADDRESS ================= -->

<div class="address-container">
    <form action="{{ route('address.store') }}" method="POST" id="addressForm">
        @csrf
        
        <div class="address-header">
            <div style="display:flex;align-items:center;">
                <img src="img/shipping.jpg" class="shipping-icon">
                <h4>Shipping Address</h4>
            </div>
            <a href="#">Edit</a>
        </div>

        <div class="form-row two-columns">
            <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" required>
            <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" required>
        </div>
        @error('first_name')<span class="error">{{ $message }}</span>@enderror
        @error('last_name')<span class="error">{{ $message }}</span>@enderror

        <div class="form-row two-columns">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" required>
        </div>
        @error('email')<span class="error">{{ $message }}</span>@enderror
        @error('phone')<span class="error">{{ $message }}</span>@enderror

        <div class="form-row three-columns">
            <input class="city" name="city" placeholder="City" value="{{ old('city') }}" required>
            <input class="address" name="address" placeholder="Complete Address" value="{{ old('address') }}" required>
            <input class="zipcode" name="zipcode" placeholder="Zipcode" value="{{ old('zipcode') }}" required>
        </div>
        @error('city')<span class="error">{{ $message }}</span>@enderror
        @error('address')<span class="error">{{ $message }}</span>@enderror
        @error('zipcode')<span class="error">{{ $message }}</span>@enderror

        <button type="submit" class="save-address">Save Address</button>
    </form>
</div>
<!-- <div class="address-container">
<div class="address-header">
    <div style="display:flex;align-items:center;">
        <img src="img/shipping.jpg" class="shipping-icon">
        <h4>Shipping Address</h4>
    </div>
    <a href="#">Edit</a>
</div>

<div class="form-row two-columns">
    <input type="text" placeholder="First Name">
    <input type="text" placeholder="Last Name">
</div>

<div class="form-row two-columns">
    <input type="email" placeholder="Email">
    <input type="text" placeholder="Phone Number">
</div>

<div class="form-row three-columns">
    <input class="city" placeholder="City">
    <input class="address" placeholder="Complete Address">
    <input class="zipcode" placeholder="Zipcode">
</div>

<button class="save-address">Save Address</button>
</div> -->

</div>

<!-- ================= RIGHT SIDE ================= -->
<div class="col-lg-4 d-flex flex-column fixed-summary">
<div class="summary-wrapper">

<div class="order-card">
<h2>Order Summary</h2>

<div class="summary-row">
    <span>Total MRP</span>
    <span class="value">₹ {{ $cart['price'] }}</span>
</div>

<div class="summary-row">
    <span>Discount on MRP</span>
    <span class="value discount-amount">₹ 0</span>
</div>

<div class="summary-row">
    <span>Social Work Donation</span>
    <span class="value">₹ 10</span>
</div>

<div class="summary-row">
    <span>Platform Fee</span>
    <span class="value">₹ 23</span>
</div>

<hr>

<div class="summary-row total">
    <span>Total Amount</span>
    <span class="value">₹ {{ $cart['price'] + 33 }}</span>
</div>

</div>

<form method="POST" action="{{ route('order.place') }}" id="paymentForm">
@csrf
<input type="hidden" name="total_amount" value="{{ $cart['price'] + 33 }}">
<input type="hidden" name="payment_method" id="payment_method" value="card">

<button type="submit" class="place-order">Place Order</button>
</form>
</div>

<!-- ================= PAYMENT ================= -->
<h3>Payment</h3>

<div class="payment-card">
<div class="payment-tabs-container">
    <button class="payment-tab active" data-method="card">Card</button>
    <button class="payment-tab" data-method="upi">UPI</button>
    <button class="payment-tab" data-method="wallet">Wallet</button>
</div>

<button class="checkout" id="checkoutBtn">
    Checkout
    <img src="img/arrow.gif" class="checkout-arrow">
</button>
</div>

<a href="{{ route('meals') }}" class="continue-btn">
Continue Shopping
</a>

</div>
</div>

</div>
</div>
</div>

<script>
let selectedMethod = 'card';

document.querySelectorAll('.payment-tab').forEach(tab => {
    tab.addEventListener('click', function () {
        document.querySelectorAll('.payment-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        selectedMethod = this.dataset.method;
        document.getElementById('payment_method').value = selectedMethod;
    });
});

document.getElementById('checkoutBtn').addEventListener('click', function () {
    document.getElementById('paymentForm').submit();
});
</script>
<!-- <script>
document.addEventListener('DOMContentLoaded', function () {

  // PLUS / MINUS BUTTONS
  document.querySelectorAll('.shopping-cart-item').forEach(cartItem => {
    const minusBtn = cartItem.querySelector('.qty-btn:first-child');
    const plusBtn  = cartItem.querySelector('.qty-btn:last-child');
    const qtySpan  = cartItem.querySelector('.qty-value');

    let qty = parseInt(qtySpan.innerText) || 1;

    minusBtn.addEventListener('click', function () {
      if (qty > 1) {
        qty--;
        qtySpan.innerText = qty;
      }
    });

    plusBtn.addEventListener('click', function () {
      qty++;
      qtySpan.innerText = qty;
    });
  });

  // REMOVE BUTTON
  document.querySelectorAll('.shopping-cart-item .action-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const item = this.closest('.shopping-cart-item');
      if (item && confirm('Remove this item from cart?')) {
        item.remove();
      }
    });
  });

});
</script> -->
<script>
document.addEventListener('DOMContentLoaded', function () {

  const BASE_PRICE = {{ $cart['price'] }};

  document.querySelectorAll('.shopping-cart-item').forEach(cartItem => {
    const minusBtn = cartItem.querySelector('.qty-btn:first-child');
    const plusBtn  = cartItem.querySelector('.qty-btn:last-child');
    const qtySpan  = cartItem.querySelector('.qty-value');

    const priceTop    = cartItem.querySelector('.price-top');
    const priceBottom = cartItem.querySelector('.price-bottom');

    const summaryMRP   = document.querySelector('.summary-row .value');
    const totalAmount  = document.querySelector('.summary-row.total .value');
    const hiddenInput  = document.querySelector('input[name="total_amount"]');

    let qty = parseInt(qtySpan.innerText) || 1;

    function updatePrices() {
      const newPrice = BASE_PRICE * qty;
      const finalTotal = newPrice + 33;

      priceTop.innerText = `₹${newPrice}`;
      priceBottom.innerText = `₹${newPrice.toFixed(2)}`;

      summaryMRP.innerText = `₹ ${newPrice}`;
      totalAmount.innerText = `₹ ${finalTotal}`;
      hiddenInput.value = finalTotal;
    }

    minusBtn.addEventListener('click', function () {
      if (qty > 1) {
        qty--;
        qtySpan.innerText = qty;
        updatePrices();
      }
    });

    plusBtn.addEventListener('click', function () {
      qty++;
      qtySpan.innerText = qty;
      updatePrices();
    });
  });

  // REMOVE BUTTON (unchanged)
  document.querySelectorAll('.shopping-cart-item .action-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const item = this.closest('.shopping-cart-item');
      if (item && confirm('Remove this item from cart?')) {
        item.remove();
      }
    });
  });

});
</script>

@endsection
