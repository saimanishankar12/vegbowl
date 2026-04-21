    <?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\VegbowlController;
    use App\Http\Controllers\NewsletterController;
    use App\Http\Controllers\ContactusController;
    use App\Http\Controllers\CateringController;
    use App\Mail\SendOtpMail;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\MenuController;
    use App\Http\Controllers\AdminController;
    use App\Http\Controllers\DashboardController;
     use App\Http\Controllers\AddressController;
    use App\Http\Controllers\RazorpayController;
      use App\Http\Controllers\AdminProfileController;


    Route::fallback(function () {
        return view('errors.404');
    });


    //HOME PAGE
    Route::get('/',[VegbowlController::class,'getHome'])->name('home');
    Route::post('/newsletter-store', [NewsletterController::class, 'store'])
        ->name('newsletter.store');

    //ABOUT    
    Route::get('/about',[VegbowlController::class,'getAbout'])->name('about');

    //CATERING
    Route::get('/catering',[VegbowlController::class,'getCatering'])->name('catering');
    Route::post('/submit-corporate-catering', [CateringController::class, 'storeCorporate'])->name('corporate-catering.store');
    Route::post('/events/store', [CateringController::class, 'storeEvent'])->name('event-catering.store');

    //CONTACT US
    Route::get('/contactus',[VegbowlController::class,'getContact'])->name('contact');
    Route::post('/contact-submit', [ContactusController::class, 'store'])
        ->name('contact.store');

    //SIGNUP
    Route::get('/signup',[VegbowlController::class,'getSignup'])->name('signup');
    Route::post('/register/send-otp', [AuthController::class, 'sendOtp'])
        ->name('register.sendOtp');
    Route::get('/verify-otp', function () {
        return view('verify-otp');
    })->name('verifyOtpPage');
    Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])
        ->name('register.verifyOtp');

    //LOGIN
    Route::get('/login',[VegbowlController::class,'getLogin'])->name('user.login')->middleware('guest');
    Route::post('/login', [AuthController::class, 'login']) ->name('login.submit');

    //USER FORGOT PASSWORD
    Route::get('/user-forgot-password', [AuthController::class, 'forgotPasswordForm'])
        ->name('forgot.form');
    Route::post('/user-forgot-password', [AuthController::class, 'checkEmail'])
        ->name('forgot.checkEmail');
    Route::post('/user-forgot-password/send-otp', [AuthController::class, 'sendForgotOtp'])
        ->name('forgot.sendOtp');
    Route::post('/user-forgot-password/verify-otp', [AuthController::class, 'verifyForgotOtp'])
        ->name('forgot.verifyOtp');

    //AUTHENTICATION ALLOW MENU PAGE ONLY IF LOGIN
    Route::get('/menu', [MenuController::class, 'index'])
        ->name('menu')
        ->middleware('auth');
    // IMPORTED FROM RAMYA
    Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store')->middleware('auth');
    Route::get('/meals', [VegbowlController::class, 'getMeals'])
        ->name('meals');

    Route::get('/cart', [VegbowlController::class, 'getCart'])
        ->name('cart')
        ->middleware('auth');
    //IMPORTED FORM RAMYA
    Route::post('/cart/store-plan', [MenuController::class, 'storePlanSession'])
        ->name('cart.store.plan')
        ->middleware('auth');

    Route::get('/popup', [VegbowlController::class, 'getPopup'])
        ->name('popup')
        ->middleware('auth');

        Route::post('/address/store', [AddressController::class, 'store'])->name('address.store')->middleware('auth');


    //RAZORPAY ROUTES
    Route::post('/order/place', [RazorpayController::class, 'createOrder'])
        ->name('order.place');

    Route::get('/payment-success', [RazorpayController::class, 'paymentSuccess'])
        ->name('payment.success');



    //Admin routes
    Route::get('/admin-register', [AdminController::class, 'getAdminRegister'])
        ->name('admin-register');
    Route::post('/admin/send-otp', [AdminController::class, 'adminSendOtp'])
        ->name('admin.sendOtp');
    Route::post('/admin/verify-otp', [AdminController::class, 'adminVerifyOtp'])
        ->name('admin.verifyOtp');
    Route::get('/success-msg', [AdminController::class, 'getSuccessMsg'])
        ->name('admin-success-msg');   
    Route::get('/admin-login', [AdminController::class, 'getLogin'])
        ->name('login');

    Route::post('/admin/login', [AdminController::class, 'adminLogin'])
        ->name('admin.login.submit');

    // Route::get('/admin/dashboard', function () {
    //     return view('Admin.dashboard');
    // })->name('admin.dashboard');


    Route::get('/admin/dashboard', function () {
        return view('Admin.dashboard-charts');
    })
    ->name('admin.dashboard')
    ->middleware('auth:admin');






    // Route::prefix('admin')->middleware('auth:admin')->group(function () {
    //     Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    //     Route::get('/catering/event-catering', [DashboardController::class, 'getEventCatering'])->name('event-catering');
    // });


    // Forgot password flow
    // Route::get('/forgot-password', [AdminController::class, 'showForgotPasswordForm'])->name('forgot.password');
    // Route::post('/admin-forgot-password', [AdminController::class, 'sendOtp'])->name('forgot.password.send');

    // Route::get('/verify-otp', [AdminController::class, 'showOtpForm'])->name('otp.form');
    // Route::post('/verify-otp', [AdminController::class, 'verifyOtp'])->name('otp.verify');

    // Route::get('/reset-password', [AdminController::class, 'showResetPasswordForm'])->name('reset.password.form');
    // Route::post('/reset-password', [AdminController::class, 'resetPassword'])->name('reset.password.submit');




    Route::middleware('password-reset-flow')->group(function () {
        
        //STEP 1: Forgot Password Form
        Route::get('/admin-forgot-password', [AdminController::class, 'showForgotPasswordForm'])
            ->name('forgot.password');


        
        // STEP 1: Send OTP to email
        Route::post('/admin-forgot-password', [AdminController::class, 'sendOtp'])
            ->name('forgot.password.send');

        // STEP 2: OTP Verification Form (PROTECTED - requires email verified)
        Route::get('/admin-verify-otp', [AdminController::class, 'showOtpForm'])
            ->name('otp.form');
        
        // STEP 2: Verify OTP (PROTECTED - requires email verified)
        Route::post('/admin-verify-otp', [AdminController::class, 'verifyOtp'])
            ->name('otp.verify');

        // STEP 3: Password Reset Form (PROTECTED - requires OTP verified)
        Route::get('/admin-reset-password', [AdminController::class, 'showResetPasswordForm'])
            ->name('reset.password.form');
        
        // STEP 3: Save New Password (PROTECTED - requires OTP verified)
        Route::post('/admin-reset-password', [AdminController::class, 'resetPassword'])
            ->name('reset.password.submit');

            Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });



    // logout group
    Route::middleware(['auth:admin', 'nocache'])->group(function () {

        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');
        //  Route::get('/catering/event-catering',[DashboardController::class,'eventCateringData'])
        //  ->name('event-catering')->middleware('auth:admin');


        Route::get('/catering/event-catering',[DashboardController::class, 'eventCateringData'])->name('event-catering');
        Route::get('/catering/corporate-catering',[DashboardController::class, 'corporateCateringData'])->name('corporate-catering'); 
        Route::get('/admin/contactus',[DashboardController::class, 'contactUsData'])->name('admin-contactus'); 
        Route::get('/admin/emails-newsletters',[DashboardController::class, 'emailsandnewslettersData'])->name('admin-newsletters-emails');
        Route::get('/admin/users-data',[DashboardController::class, 'userData'])->name('admin-user-data');  
        Route::get('/admin/shipping-address-data',[DashboardController::class, 'shippingAddressData'])->name('admin-shipping-address-data');  
    
//admin profile
// Route::get('/admin/profile', [AdminController::class, 'profile'])
//     ->middleware('auth:admin')
//     ->name('admin.profile');

// Route::post('/admin/profile/update', [AdminController::class, 'updateProfile'])
//     ->middleware('auth:admin')
//     ->name('admin.profile.update');




       

// Admin routes
// Route::get('/admin/menu', [DashboardController::class, 'admin'])->name('admin.menu');
// Route::post('/admin/category/update/{id}', [DashboardController::class, 'updateCategory'])->name('admin.category.update');
// Route::post('/admin/item/update/{id}', [DashboardController::class, 'updateItem'])->name('admin.item.update');
// Route::post('/admin/item/add', [DashboardController::class, 'addItem'])->name('admin.item.add');
// Route::post('/admin/item/delete/{id}', [DashboardController::class, 'deleteItem'])->name('admin.item.delete');

   // Categories Routes
    Route::get('/admin/categories', [DashboardController::class, 'categoriesIndex'])->name('admin.categories.index');
    Route::get('/admin/categories/create', [DashboardController::class, 'categoriesCreate'])->name('admin.categories.create');
    Route::post('/admin/categories', [DashboardController::class, 'categoriesStore'])->name('admin.categories.store');
    Route::get('/admin/categories/{id}/edit', [DashboardController::class, 'categoriesEdit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{id}', [DashboardController::class, 'categoriesUpdate'])->name('admin.categories.update');
    Route::delete('/admin/categories/{id}', [DashboardController::class, 'categoriesDestroy'])->name('admin.categories.destroy');

    // Items Routes
    Route::get('/admin/items', [DashboardController::class, 'itemsIndex'])->name('admin.items.index');
    Route::post('/admin/items', [DashboardController::class, 'itemsStore'])->name('admin.items.store');
    Route::get('/admin/items/{id}/edit', [DashboardController::class, 'itemsEdit'])->name('admin.items.edit');
    Route::put('/admin/items/{id}', [DashboardController::class, 'itemsUpdate'])->name('admin.items.update');
    Route::delete('/admin/items/{id}', [DashboardController::class, 'itemsDestroy'])->name('admin.items.destroy');
    //ADMIN PROFILE
    Route::get('/profile',[AdminProfileController::class, 'index'])  ->name('admin.profile');
    Route::put('/profile/update', [AdminProfileController::class, 'update']) ->name('admin.profile.update');
    });


  

