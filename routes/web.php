<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VegbowlController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContactusController;
use App\Http\Controllers\CateringController;
use App\Mail\SendOtpMail;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;



Route::get('/',[VegbowlController::class,'getHome'])->name('home');
Route::get('/home',[VegbowlController::class,'getHome'])->name('home');
Route::post('/newsletter-store', [NewsletterController::class, 'store'])
    ->name('newsletter.store');

Route::get('/about',[VegbowlController::class,'getAbout'])->name('about');

Route::get('/catering',[VegbowlController::class,'getCatering'])->name('catering');
Route::post('/submit-corporate-catering', [CateringController::class, 'storeCorporate'])->name('corporate-catering.store');
Route::post('/events/store', [CateringController::class, 'storeEvent'])->name('event-catering.store');


Route::get('/contactus',[VegbowlController::class,'getContact'])->name('contact');
Route::post('/contact-submit', [ContactusController::class, 'store'])
    ->name('contact.store');

Route::get('/signup',[VegbowlController::class,'getSignup'])->name('signup');
Route::post('/register/send-otp', [AuthController::class, 'sendOtp'])
    ->name('register.sendOtp');
Route::get('/verify-otp', function () {
    return view('verify-otp');
})->name('verifyOtpPage');
Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])
    ->name('register.verifyOtp');


Route::get('/login',[VegbowlController::class,'getLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])
    ->name('forgot.form');

Route::post('/forgot-password', [AuthController::class, 'checkEmail'])
    ->name('forgot.checkEmail');

Route::post('/forgot-password/send-otp', [AuthController::class, 'sendForgotOtp'])
    ->name('forgot.sendOtp');

Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyForgotOtp'])
    ->name('forgot.verifyOtp');


// Protected Routes - Require Authentication
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu')
    ->middleware('auth');

Route::get('/meals', [VegbowlController::class, 'getMeals'])
    ->name('meals');

Route::get('/cart', [VegbowlController::class, 'getCart'])
    ->name('cart')
    ->middleware('auth');

Route::get('/popup', [VegbowlController::class, 'getPopup'])
    ->name('popup')
    ->middleware('auth');