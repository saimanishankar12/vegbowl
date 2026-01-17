@extends('Layouts.app')
@section('title','Vegbowl |About')
@section('content')
<body>
    <!-- =============================== HERO SECTION =============================== -->
    <link rel="stylesheet" href="{{asset('css/about.css')}}">
    <section class="hero-header">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT SIDE -->
                <div class="col-lg-6 hero-text">
                    <h1 class="small-title  ">About Us</h1>
                    <p style="font-size:25px;">The point of using Lorem Ipsum is that it has <br>a more-or-less normal
                        distribution</p>
                </div>

                <!-- RIGHT SIDE IMAGES -->
                <div class="col-lg-6">
                    <div class="hero-images">
                        <div class="img-box">
                            <img src="img/about1.jpg" alt="">
                        </div>
                        <div class="img-box">
                            <img src="img/about2.jpg" alt="">
                        </div>
                        <div class="img-box">
                            <img src="img/about3.jpeg" alt="">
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


        </div>
    </section>

    <section class="about-section container my-5">

        <div class="cards-wrap">

            <!-- Card 1 -->
            <div class="info-card">
                <img src="img/a1.png" class="info-img" alt="">
                <div class="card-body">
                    <h3 class="title">Who Are We ?</h3>
                    <p>
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s...
                    </p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="info-card">
                <img src="img/a2.png" class="info-img" alt="">
                <div class="card-body">
                    <h3 class="title green">Our Values & Approach</h3>
                    <p>
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s...
                    </p>
                </div>
            </div>

        </div>

        </div>
        </div>
    </section>

    <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
        <div class="contact-btn"><i class="fa fa-phone"></i> +91 91234 56789</div>
        <div class="contact-btn"><i class="fa fa-envelope"></i> info@vegbowl.com</div>
    </div>








    <!----- join with us        -------------->
    <div class="title-with-lines">
        <span>Please join us with me</span>
    </div>

    <section class="social-follow-section">

        <div class="social-card">
            <img src="img/fb1.png" class="social-img" alt="">
            <div class="follow-badge">Follow Now</div>
        </div>

        <div class="social-card">
            <img src="img/insta1.png" class="social-img" alt="">
            <div class="follow-badge">Follow Now</div>
        </div>

        <div class="social-card">
            <img src="img/twitter.png" class="social-img" alt="">
            <div class="follow-badge">Follow Now</div>
        </div>

    </section>




</body>

</html>
@endsection