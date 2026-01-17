@extends('Layouts.app')
@section('title','Vegbowl | Meals')
@section('content')
    <!-- =============================== HERO SECTION =============================== -->
 <link rel="stylesheet" href="{{asset('css/meals.css')}}">
    <section class="hero-header">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT SIDE -->
                <div class="col-lg-6 hero-text">
                    <h1 class="small-title">Meals Page</h1>
                    <p>The point of using Lorem Ipsum is that it has <br>a more-or-less normal distribution</p>
                </div>

                <!-- RIGHT SIDE IMAGES -->
                <div class="col-lg-6 hero-image-column">
                    <div class="hero-images">
                        <div class="img-box">
                            <img src="img/meals.png" class="full-banner" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!----book now----->

    <div class="meal-section container">
        <div class="swiper mealSwiper">
            <div class="swiper-wrapper">
                <!-- Monthly Box -->
                <div class="swiper-slide">
                    <div class="meal-card">
                        <img src="img/m1.png" alt="Monthly Box">
                        <h3 class="meal-title">Monthly<br>Meal Box</h3>
                        <ul class="meal-details">
                            <li><b>Curries</b> <br> 2</li>
                            <li><b>White Rice</b> <br> 500gms</li>
                            <li><b>Pulka</b> <br> 2</li>
                            <li>Rasam / Sambar</li>
                            <li>Pickle / Papad</li>
                        </ul>
                        <a href="{{route('menu')}}" class="book-btn">📦 Book Now</a>
                    </div>
                </div>

                <!-- Weekly Box -->
                <div class="swiper-slide">
                    <div class="meal-card">
                        <img src="img/m2.png" alt="Weekly Box">
                        <h3 class="meal-title">Weekly<br>Meal Box</h3>
                        <ul class="meal-details">
                            <li><b>Curries</b> <br> 2</li>
                            <li><b>White Rice</b> <br> 500gms</li>
                            <li><b>Pulka</b> <br> 2</li>
                            <li>Rasam / Sambar</li>
                            <li>Pickle / Papad</li>
                        </ul>
                        <a href="{{route('menu')}}" class="book-btn">📦 Book Now</a>
                    </div>
                </div>

                <!-- Weekend Box -->
                <div class="swiper-slide">
                    <div class="meal-card">
                        <img src="img/m4.png" alt="Weekend Box">
                        <h3 class="meal-title">Old People<br>Meal Box</h3>
                        <ul class="meal-details">
                            <li><b>Curries</b> <br> 2</li>
                            <li><b>Biryani / White Rice</b> <br> 500gms</li>
                            <li><b>Pulka</b> <br> 2</li>
                            <li>Rasam / Sambar</li>
                            <li>Pickle / Papad</li>
                        </ul>
                        <a href="{{route('menu')}}" class="book-btn">📦 Book Now</a>
                    </div>
                </div>

                <!-- Snacks Box -->
                <div class="swiper-slide">
                    <div class="meal-card">
                        <img src="img/m4.png" alt="Weekend Box">
                        <h3 class="meal-title">Snacks<br>Meal Box</h3>
                        <ul class="meal-details">
                            <li><b>samosa</b> <br> 2</li>
                            <li><b>veg puff</b> <br> 500gms</li>
                            <li><b>Pulka</b> <br> 2</li>
                            <li>Rasam / Sambar</li>
                            <li>Pickle / Papad</li>
                        </ul>
                        <a href="{{route('menu')}}" class="book-btn">📦 Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Swiper Pagination -->

            <div class="swiper-pagination"></div>

            <!-- Swiper Navigation -->

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>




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




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".mealSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 30,
                },
            },
        });

        // Save plan selection to localStorage
        document.querySelectorAll('.book-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                const planName = this.closest('.meal-card').querySelector('.meal-title').innerText.replace('<br>', ' ').trim();
                let context = JSON.parse(localStorage.getItem('vegBowlContext')) || {};
                context.plan = planName;
                localStorage.setItem('vegBowlContext', JSON.stringify(context));
            });
        });
    </script>
@endsection
