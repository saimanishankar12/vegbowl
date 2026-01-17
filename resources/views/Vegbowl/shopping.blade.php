@extends('Layouts.app')
@section('title','Vegbowl | Cart')
@section('content')
    <!-- =============================== SHOPPING CART =============================== -->
         <link rel="stylesheet" href="{{asset('css/shopping.css')}}">
    <div class="container-fluid p-0">
        <div class="container custom-container">
            <div class="row g-4">

                <!-- LEFT SIDE -->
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

                        <!-- Scrollable Cart List -->
                        <!-- Scrollable Cart List -->
                        <div class="cart-scroll">


                            <!-- Header -->
                            <div class="shopping-cart-header">
                                <h1 class="shopping-cart-title">Your Shopping Cart</h1>
                                <p class="shopping-cart-subtitle">Make sure everything looks right before checkout.</p>
                            </div>

                            <!-- Cart Items -->
                            <div class="shopping-cart-items">

                                <!-- ITEM 1 -->
                                <div class="shopping-cart-item">
                                    <img src="img/month.jpg" alt="Meal">
                                    <div class="shopping-cart-details">
                                        <h3>Monthly Meals</h3>
                                        <p>The point of using Lorem Ipsum is that it has a more-or-less normal
                                            distribution
                                        </p>
                                        <div class="actions">
                                            <div class="qty">
                                                <button class="qty-btn">-</button>
                                                <span class="qty-value">1</span>
                                                <button class="qty-btn">+</button>
                                            </div>
                                            <img src="img/delete.jpg" alt="Remove" class="action-btn">
                                            <span class="action-text">Remove</span>
                                            <img src="img/remove.jpg" alt="Bookmark" class="action-btn">
                                        </div>
                                    </div>
                                    <div class="price">
                                        <span class="price-top">₹126</span>
                                        <span class="price-bottom">₹126.00</span>
                                    </div>
                                </div>

                                <!-- ITEM 2 -->
                                <div class="shopping-cart-item">
                                    <img src="img/week.jpg" alt="Meal">
                                    <div class="shopping-cart-details">
                                        <h3>Weekly Meals</h3>
                                        <p>The point of using Lorem Ipsum is that it has a more-or-less normal
                                            distribution
                                        </p>
                                        <div class="actions">
                                            <div class="qty">
                                                <button class="qty-btn">-</button>
                                                <span class="qty-value">1</span>
                                                <button class="qty-btn">+</button>
                                            </div>
                                            <img src="img/delete.jpg" alt="Remove" class="action-btn">
                                            <span class="action-text">Remove</span>
                                            <img src="img/remove.jpg" alt="Bookmark" class="action-btn">
                                        </div>
                                    </div>
                                    <div class="price">
                                        <span class="price-top">₹2406</span>
                                        <span class="price-bottom">₹2406.00</span>
                                    </div>
                                </div>

                                <!-- ITEM 3 -->
                                <div class="shopping-cart-item">
                                    <img src="img/month.jpg" alt="Meal">
                                    <div class="shopping-cart-details">
                                        <h3>Monthly Meals</h3>
                                        <p>The point of using Lorem Ipsum is that it has a more-or-less normal
                                            distribution
                                        </p>
                                        <div class="actions">
                                            <div class="qty">
                                                <button class="qty-btn">-</button>
                                                <span class="qty-value">1</span>
                                                <button class="qty-btn">+</button>
                                            </div>
                                            <img src="img/delete.jpg" alt="Remove" class="action-btn">
                                            <span class="action-text">Remove</span>
                                            <img src="img/remove.jpg" alt="Bookmark" class="action-btn">
                                        </div>
                                    </div>
                                    <div class="price">
                                        <span class="price-top">₹1600</span>
                                        <span class="price-bottom">₹1600.00</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="shopping-cart-footer">
                            <button class="btn-dark">Save Cart</button>
                            <a href="sho" class="clear">Clear</a>
                        </div>
                    </div>

                    <!-- Coupon -->
                    <div class="coupon-container">
                        <div class="coupon-card">
                            <div class="coupon-left">
                                <img src="img/coupon.jpg" class="coupon-icon">
                                <div>
                                    <h4>Apply Coupon</h4>
                                    <p><span>Login</span> to get upto ₹1000 OFF</p>
                                </div>
                            </div>
                            <button class="apply-btn">APPLY</button>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="address-container">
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
                    </div>

                </div>

                <!--------------------- RIGHT SIDE --------------------------------------->
                <div class="col-lg-4 d-flex flex-column  fixed-summary">
                    <div class="summary-wrapper" style="width:100%; position: sticky; height: fit-content; ">

                        <!-- Order Summary -->
                        <div class="right-side">
                            <div class="order-card">
                                <h2>Order Summary</h2>

                                <div class="summary-row">
                                    <span>Total MRP</span>
                                    <span class="value">₹ 8,999</span>
                                </div>

                                <div class="summary-row">
                                    <span>Discount on MRP</span>
                                    <span class="value discount-amount">₹ 6,480</span>
                                </div>
                                <div class="summary-row"><span>Discount on MRP</span><span class="discount-red">- Apply
                                        Coupon</span></div>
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
                                    <span class="value">₹ 2,552</span>
                                </div>

                                <hr>
                                <button class="place-order">Place Order</button>
                            </div>

                            <h3>Payment</h3>

                            <div class="payment-card">

                                <div class="payment-tabs-container">

                                    <button class="active">
                                        Card</button>
                                    <button>UPI</button>
                                    <button>Wallet</button>
                                </div>
                                <button class="checkout">
                                    Checkout
                                    <img src="img/arrow.gif" alt="Arrow" class="checkout-arrow">
                                </button>
                            </div>

                            <a href="{{route('meals')}}" class="continue-btn">Continue Shopping</a>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
 <script src="{{asset('js/shopping.js')}}"></script>
@endsection