<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Veg Bowl – Delicious Meals')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="icon" href="img/logo.png">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">


</head>

<style>
    body {
        padding-top: 30px;
    }
</style>

<body>


    <!--  BORDER IMAGE BELOW NAVBAR -->
    <div class="nav-border"></div>


    <!-- =============================== NAVBAR =============================== -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="img/logo.png" class="logo-img">

            </a>


            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('about')}}">About Us</a></li>


                    <li class="nav-item"><a class="nav-link" href="{{route('meals')}}">Meals Plan</a></li>


                    <li class="nav-item"><a class="nav-link" href="{{route('catering')}}">Catering</a></li>

                    <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('user.login')}}">Login</a></li>

                    <li class="nav-item ms-lg-3">
                        <a class="pickles-btn" href="#">
                            <img src="img/cart.png" class="cart-icon" alt="cart">
                            <span>Authentic Pickles</span>
                        </a>
                    </li>


                </ul>
            </div>
        </div>
        </div>
    </nav>


    <div class="nav-bottom-border"></div>

    <!-- =============================== HERO SECTION =============================== -->
     <main>
        @yield('content')
     </main>
   
    <!-- =============================== NEWSLETTER =============================== -->
     <section class="newsletter-wrapper">
      @if(session('success'))
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="alert alert-success text-center py-2">
                {{ session('success') }}
            </div>
        </div>
    </div>
@endif

        <div class="container newsletter-box">
            <h4 class="text-start mb-0">Email<br>News Letter</h4>

            <!-- <form class="newsletter-form">
                <input type="text" class="form-control" placeholder="Name">
                <input type="text" class="form-control" placeholder="Email / Phone Number">
                <button class="btn submit-btn">Submit</button>
            </form> -->


<!-- @if(session('success'))
    <div class="alert alert-success text-center mb-3">
        {{ session('success') }}
    </div>
@endif -->


            <form class="newsletter-form" method="POST" action="{{ route('newsletter.store') }}">
    @csrf

    <input type="text" 
           name="news_name" 
           class="form-control" 
           placeholder="Name"
           value="{{ old('news_name') }}" required>
            
    @error('news_name')
        <small class="text-danger">{{ $message }}</small>
    @enderror

    <input type="text" 
           name="news_contact" 
           class="form-control" 
           placeholder="Email / Phone Number"
           value="{{ old('news_contact') }}" required>

    @error('news_contact')
        <small class="text-danger">{{ $message }}</small>
    @enderror

    <button class="btn submit-btn" type="submit">Submit</button>
</form>

        </div>
    </section>

    <!-- =============================== FOOTER =============================== -->
    <footer class="footer-section">

        <!-- pattern between newsletter & footer -->
        <div class="pattern-bg"></div>

        <div class="container footer-content">
            <div class="row">

                <div class="col-md-4 footer-col">
                    <img src="img/Footer_logo.png" class="footer-logo" alt="">
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>

                    <h5 class="mt-3">Social Media</h5>
                    <div class="social-icons">
                        <a href="https://facebook.com/YOUR_PAGE" target="_blank">
                            <img src="img/facebook.png" alt="Facebook">
                        </a>

                        <a href="https://instagram.com/YOUR_PAGE" target="_blank">
                            <img src="img/insta.png" alt="Instagram">
                        </a>

                        <a href="https://linkedin.com/YOUR_PROFILE" target="_blank">
                            <img src="img/linkedin.png" alt="LinkedIn">
                        </a>

                        <a href="https://youtube.com/YOUR_CHANNEL" target="_blank">
                            <img src="img/youtube.png" alt="YouTube">
                        </a>

                        <a href="https://wa.me/YOUR_NUMBER" target="_blank">
                            <img src="img/whatsapp.png" alt="WhatsApp">
                        </a>
                    </div>

                </div>

                <div class="col-md-2 footer-col">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{route('home')}}">Home</a></li>
                        <li><a href="{{route('meals')}}">Shop</a></li>
                        <li><a href="{{route('about')}}">About Us</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="{{route('contact')}}">Contact</a></li>
                    </ul>
                </div>

                <div class="col-md-3 footer-col">
                    <h5>Accounts</h5>
                    <ul class="footer-links">
                        <li><a href="#">Returns & Exchanges</a></li>
                        <li><a href="#">Payment Terms</a></li>
                        <li><a href="#">Payment & Pricing</a></li>
                        <li><a href="#">Terms Of Use</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="col-md-3 footer-col">
                    <h5>Contact</h5>
                    <p><i class="fas fa-map-marker-alt" style="color:#f7c700; margin-right:8px;"></i>
                        Dallas Centre Rd,<br>
                        Silpa Gram Craft Village,<br>
                        Hyderabad
                    </p>

                    <p><i class="fa fa-phone"></i> +91 91234 56789</p>
                    <p><i class="fa fa-envelope"></i> sampledemo@domain.com</p>
                </div>

            </div>

            <hr style="border-color:#ffffff55">

            <div class="text-center copyright">
                Copyright © 2025 vegbowl.com | All Rights Reserved |
                Designed by <strong>Kustard</strong>
            </div>
        </div>
    </footer>
    <div class="footer-bottom-border"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            padding-top: 30px;
        }
    </style>



    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const mealSwiper = new Swiper(".mealSwiper", {
                slidesPerView: 3,          // 👈 KEY POINT
                spaceBetween: 20,
                loop: true,

                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },

                allowTouchMove: true,
                simulateTouch: true,
                grabCursor: true,

                breakpoints: {
                    0: { slidesPerView: 1 },
                    768: { slidesPerView: 2 },
                    992: { slidesPerView: 3 }
                }
            });

            // Pause autoplay on hover (desktop)
            const swiperEl = document.querySelector(".mealSwiper");
            swiperEl.addEventListener("mouseenter", () => mealSwiper.autoplay.stop());
            swiperEl.addEventListener("mouseleave", () => mealSwiper.autoplay.start());

        });
    </script>




    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


</body>

</html>