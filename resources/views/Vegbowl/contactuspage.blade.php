@extends('Layouts.app')
@section('title','Vegbowl | Contactus')
@section('content')
  


<body>
  <link rel="stylesheet" href="{{asset('css/contact.css')}}">
    <!-----hero section----->
    <section class="hero-header">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT SIDE -->
                <div class="col-lg-6 hero-text">
                    <h1 class="small-title">Contact Us</h1>
                    <p style="color: black;">The point of using Lorem Ipsum is that it has <br>a more-or-less normal
                        distribution</p>
                </div>

                <!-- RIGHT SIDE IMAGES -->
                <div class="col-lg-6 hero-image-column">
                    <div class="hero-images">
                        <div class="img-box" style="margin-top: -40px; ">
                            <img src="img/meals.png" class="full-banner" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-------        contact form     -------->
    <section class="contact-section">
        <div class="contact-container">

            <!-- LEFT FORM -->


<div class="contact-form mt-lg-5 mt-3">

    <!-- Success Message -->
    @if(session('success'))
        <h3 style="color: green;">{{ session('success') }}</h3>
    @endif

   <form method="POST" action="{{ route('contact.store') }}">
        @csrf

        <!-- Full Name -->
        <label>Full Name</label>
        <input type="text"
               name="full_name"
               value="{{ old('full_name') }}"
               placeholder="Vegbowl">

        @error('full_name')
            <span style="color:red;">{{ $message }}</span>
        @enderror

        <!-- Email -->
        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="info@vegbowl.com">

        @error('email')
            <span style="color:red;">{{ $message }}</span>
        @enderror

        <!-- Message -->
        <label>About your inquiry</label>
        <textarea name="message"
                  placeholder="Enter Your Message">{{ old('message') }}</textarea>
        @error('message')
            <span style="color:red;">{{ $message }}</span>
        @enderror

        <button type="submit">Submit</button>
    </form>
</div>










            <!-- <div class="contact-form mt-lg-5 mt-3">

                <label>Full Name</label>
                <input type="text" placeholder="vegbowl">

                <label>Email</label>
                <input type="email" placeholder="info@vegbowl">

                <label>About your inquiry</label>
                <textarea placeholder="Enter Your Message"></textarea>

                <button type="submit">Submit</button>
            </div> -->

            <!-- RIGHT INFO -->
            <div class="contact-info">
                <h2>Contact us</h2>
                <p>We’ll show you self-help options first. Additional help is available if you need it, including live
                    chat with our specialist.</p>

                <div class="info-grid">

                    <div class="info-card cream">
                        <span class="icon">📋</span>
                        <h4>Our Food Menu</h4>
                        <small>vegbowl.com/Menu</small>
                    </div>

                    <div class="info-card green">
                        <span class="icon">✉️</span>
                        <h4>Our Email</h4>
                        <small>info@vegbowl.com</small>
                    </div>

                    <div class="info-card purple">
                        <span class="icon">📞</span>
                        <h4>Phone</h4>
                        <small>+91 91234 56789</small>
                    </div>

                    <div class="info-card gray">
                        <span class="icon">📍</span>
                        <h4>Visit Us</h4>
                        <small>your address here.</small>
                    </div>

                </div>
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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
@endsection
