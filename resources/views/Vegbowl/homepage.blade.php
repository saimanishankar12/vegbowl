@extends('Layouts.app')
@section('title','Vegbowl|Home')
@section('content')
    <section class="hero-header">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT SIDE — TEXT -->
                <div class="col-lg-6 hero-text mb-5 mb-lg-0">
                    <h1 class="small-title">Enjoy Your</h1>
                    <h1 class="big-title">Delicious Meal</h1>
                    <p>The point of using Lorem Ipsum is that it has a more or less normal distribution.</p>
                </div>

                <!-- RIGHT SIDE — IMAGE -->
                <div class="col-lg-6 text-center">
                    <div class="yellow-box">
                        <img src="{{asset('img/rounde.png')}}" class="hero-img" alt="">
                    </div>
                </div>

            </div>


            <!-- PATTERN STRIP -->
            <div class="hero-pattern"></div>
    </section>



    <!-- =============================== MEAL PLANS BOXES =============================== -->

    <section class="meal-ticket-section py-5">
        <div class="container">

            <div class="swiper mealSwiper">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="meal-ticket bg-monthly">
                            <img src="{{asset('img/monthly.jpeg')}}">
                            <div class="meal-ticket-text">
                                <p class="subtitle">Monthly</p>
                                <h2 class="title">Meal<br>Box</h2>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="meal-ticket bg-weekly">
                            <img src="img/weeklmeal.jpg">
                            <div class="meal-ticket-text">
                                <p class="subtitle">Weekly</p>
                                <h2 class="title">Meal<br>Box</h2>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="meal-ticket bg-weekend">
                            <img src="img/weekend.jpeg">
                            <div class="meal-ticket-text">
                                <p class="subtitle">Old</p>
                                <h2 class="title">People<br>Meal</h2>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="meal-ticket bg-weekend">
                            <img src="img/weekend.jpeg">
                            <div class="meal-ticket-text">
                                <p class="subtitle">Snacks</p>
                                <h2 class="title">Time<br>Favorites</h2>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!----------- ABOUT ---------------- -->

    <section class="about-section text-center py-5">
        <div class="container">
            <h3 class="text-warning" style="margin-bottom:5px;  font-size: 50px;">About</h3>
            <h1>
                <span style="color: green;  font-size: 50px;">Veg</span>
                <span class="text-warning  font-size: 50px;">Bowl</span>
                <span style="color: green;  font-size: 50px;">Cloud Kitchen</span>
            </h1>


            <p class="mt-3">
                At Veg Bowl, we serve freshly cooked vegetarian meals made with authentic flavors, premium ingredients,
                and the warmth of home. Whether daily meals, monthly subscriptions, or weekend specials — every bowl
                brings you
                comfort, freshness, and satisfaction.Our chefs prepare a variety of vegetarian meals inspired by local
                flavors and home-style cooking.
                With customizable meal plans, catering options, and weekly specials, we ensure a perfect blend of
                nutrition, freshness, and authentic taste in every serving.
            </p>

            <div class="d-flex justify-content-center gap-4 mt-4 flex-wrap">
                <!-- <div class="contact-btn"><i class="fa fa-phone"></i> +91 91234 56789</div> -->
                 <a href="tel:+919123456789" class="contact-btn" style="text-decoration:none;color:black;">
                 <i class="fa fa-phone"></i> +91 91234 56789
                 </a>

                <!-- <div class="contact-btn"> -->
                    <!-- <i class="fa fa-envelope"></i> info@vegbowl.com</div> -->
                     <a href="mailto:info@vegbowl.com" class="contact-btn" style="text-decoration:none;color:black;">
                     <i class="fa fa-envelope"></i> info@vegbowl.com
                     </a>
            <!-- </div> -->
        </div>
    </section>

    <!-- MENU SECTION -->
    <section class="menu-section py-5">
        <div class="container text-center">
            <h2 class="text-warning" style="margin-bottom:5px; font-size: 50px;">Our</h2>
            <h1 style="font-size: 50px;">Veg Bowl Menu</h1>

            <!-- Slider Wrapper with Arrows -->
            <div class="menu-slider-wrapper mt-4">
                <i class="fa fa-chevron-left arrow left d-none d-md-block"></i>

                <div class="menu-slider d-flex flex-nowrap gap-4 justify-content-start justify-content-lg-center"
                    style="overflow-x: auto; scrollbar-width: none;">

                    <div class="menu-card">
                        <img src="img/sambar.jpeg">
                        <h1>Sambaar</h1>
                    </div>

                    <div class="menu-card">
                        <img src="img/panner.jpg">
                        <h1>Paneer Curry</h1>
                    </div>

                    <div class="menu-card">
                        <img src="img/potato.jpg">
                        <h1>Potato Curry</h1>
                    </div>

                    <div class="menu-card">
                        <img src="img/potato_masala.jpg">
                        <h1>Potato Masala</h1>
                    </div>

                </div>

                <i class="fa fa-chevron-right arrow right d-none d-md-block"></i>
            </div>
        </div>
    </section>

    <!-- =============================== PICKLES BANNER =============================== -->
    <section class="pickles-banner">
        <div class="container banner-inner">

            <div class="banner-content">
                <h3 class="banner-title">
                    Our Authentic <br>Traditional Pickles
                </h3>

                <a href="#" class="btn btn-shop-now">
                    <i class="fas fa-shopping-cart text-white me-2"></i> Shop Now
                </a>
            </div>

        </div>

        <div class="banner-separator"></div>
    </section>

    <!-- =============================== TESTIMONIALS =============================== -->

    <section class="testimonial-section py-5">
        <div class="container text-center">
            <h1 class="text-warning font-size: 50px; margin-bottom:1px;">Our</h1>
            <h2 style="font-size: 50px;">Clients love working with us</h2>

            <div class="row mt-4 g-4 justify-content-center">

                <div class="col-md-3">
                    <div class="testimonial-card">
                        <img src="img/team-1.jpg">
                        <h5>Mohan</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="testimonial-card">
                        <img src="img/team-2.jpg">
                        <h5>Suryq</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="testimonial-card">
                        <img src="img/team-3.jpg">
                        <h5>Chapal</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="testimonial-card">
                        <img src="img/team-4.jpg">
                        <h5>Kareem</h5>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

  
@endsection