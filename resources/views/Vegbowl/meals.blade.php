@extends('Layouts.app')

@section('title','Vegbowl | Meals')

@section('content')

<link rel="stylesheet" href="{{ asset('css/meals.css') }}">

<!-- ================= HERO SECTION ================= -->
<section class="hero-header">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 hero-text">
                <h1 class="small-title">Meals Page</h1>
                <p>The point of using Lorem Ipsum is that it has <br>a more-or-less normal distribution</p>
            </div>

            <div class="col-lg-6 hero-image-column">
                <img src="{{ asset('img/meals.png') }}" class="full-banner" alt="">
            </div>

        </div>
    </div>
</section>

<!-- ================= MEALS SECTION ================= -->
<div class="meal-section container">

    <div class="meal-carousel-wrapper">
        <div class="meal-cards-track" id="mealTrack">

            <!-- Monthly -->
            <div class="meal-card">
                <img src="{{ asset('img/m1.png') }}">
                <h3 class="meal-title">Monthly<br>Meal Box</h3>
                <ul class="meal-details">
                    <li><b>Curries</b><br>2</li>
                    <li><b>White Rice</b><br>500gms</li>
                    <li><b>Pulka</b><br>2</li>
                    <li>Rasam / Sambar</li>
                    <li>Pickle / Papad</li>
                </ul>
                <a href="javascript:void(0)" class="book-btn" onclick="selectPlan('Monthly')">
                    📦 Book Now
                </a>
            </div>

            <!-- Weekly -->
            <div class="meal-card">
                <img src="{{ asset('img/m2.png') }}">
                <h3 class="meal-title">Weekly<br>Meal Box</h3>
                <ul class="meal-details">
                    <li><b>Curries</b><br>2</li>
                    <li><b>White Rice</b><br>500gms</li>
                    <li><b>Pulka</b><br>2</li>
                    <li>Rasam / Sambar</li>
                    <li>Pickle / Papad</li>
                </ul>
                <a href="javascript:void(0)" class="book-btn" onclick="selectPlan('Weekly')">
                    📦 Book Now
                </a>
            </div>

            <!-- Old People -->
            <div class="meal-card">
                <img src="{{ asset('img/m4.png') }}">
                <h3 class="meal-title">Old People<br>Meal Box</h3>
                <ul class="meal-details">
                    <li><b>Curries</b><br>2</li>
                    <li><b>Biryani / White Rice</b><br>500gms</li>
                    <li><b>Pulka</b><br>2</li>
                    <li>Rasam / Sambar</li>
                    <li>Pickle / Papad</li>
                </ul>
                <a href="javascript:void(0)" class="book-btn" onclick="selectPlan('Old People')">
                    📦 Book Now
                </a>
            </div>

            <!-- Snacks -->
            <div class="meal-card">
                <img src="{{ asset('img/m4.png') }}">
                <h3 class="meal-title">Snacks<br>Meal Box</h3>
                <ul class="meal-details">
                    <li><b>Samosa</b><br>2</li>
                    <li><b>Veg Puff</b><br>500gms</li>
                    <li><b>Pulka</b><br>2</li>
                    <li>Rasam / Sambar</li>
                    <li>Pickle / Papad</li>
                </ul>
                <a href="javascript:void(0)" class="book-btn" onclick="selectPlan('Snacks')">
                    📦 Book Now
                </a>
            </div>

        </div>
    </div>
</div>

<!-- ================= JS ================= -->
<script>
/* =========================================================
   FIXED: SAVE PLAN WITH plan_key (THIS WAS MISSING)
   ========================================================= */
function selectPlan(planName) {

    let planKey = '';

    if (planName === 'Monthly') planKey = 'monthly';
    if (planName === 'Weekly') planKey = 'weekly';
    if (planName === 'Old People') planKey = 'old_people';
    if (planName === 'Snacks') planKey = 'snacks';

    const existingContext =
        JSON.parse(localStorage.getItem('vegBowlContext')) || {};

    // Clear previous menu ONLY if plan changes
    if (existingContext.plan_key && existingContext.plan_key !== planKey) {
        localStorage.removeItem('vegBowlMenuV3');
    }

    const context = {
        plan: planName,        // display purpose
        plan_key: planKey,     // logic purpose (VERY IMPORTANT)
        month: new Date().toLocaleString('default', { month: 'long' })
    };

    localStorage.setItem('vegBowlContext', JSON.stringify(context));

    window.location.href = "{{ route('menu') }}";
}

/* ================= CAROUSEL (UNCHANGED) ================= */
let currentIndex = 0;
let autoSlideInterval = null;

function getVisibleCards() {
    if (window.innerWidth >= 1024) return 4;
    if (window.innerWidth >= 768) return 2;
    return 1;
}

function slideMeals(direction) {
    const track = document.getElementById("mealTrack");
    if (!track) return;

    const cardWidth = track.children[0].offsetWidth + 30;
    const visibleCards = getVisibleCards();
    const maxIndex = track.children.length - visibleCards;

    currentIndex += direction;

    if (currentIndex > maxIndex) currentIndex = 0;
    if (currentIndex < 0) currentIndex = maxIndex;

    track.style.transform =
        `translateX(-${currentIndex * cardWidth}px)`;
}

function startMobileAutoScroll() {
    if (window.innerWidth <= 576) {
        if (!autoSlideInterval) {
            autoSlideInterval = setInterval(() => {
                slideMeals(1);
            }, 2500);
        }
    } else {
        clearInterval(autoSlideInterval);
        autoSlideInterval = null;
        currentIndex = 0;
        document.getElementById("mealTrack").style.transform = "translateX(0)";
    }
}

window.addEventListener("load", startMobileAutoScroll);
window.addEventListener("resize", startMobileAutoScroll);
</script>

@endsection
