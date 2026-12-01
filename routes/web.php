<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PackagesController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CalenderController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserBookingInquries;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HoroscopeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\VideoConferenceController;
use App\Http\Controllers\ProfessionalAuthController;
use App\Http\Controllers\SessionInqueriesProfessional;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Pages Routes 

// Route::get('/', function () {
//     return view('index'); // home.blade.php load karega
// });
Route::get('/', [ServiceController::class, 'home'])->name('home');
Route::get('/select-services/{id}', [ServiceController::class, 'selectServices'])->name('pages.select-services');
Route::post('/set-service', [ServiceController::class, 'setService'])->name('setService');

Route::get('/about', [ServiceController::class, 'about'])->name('about');
Route::get('/packages', [PackagesController::class, 'index'])->name('pages.packages');
Route::get('/terms-and-conditions', [ServiceController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [ServiceController::class, 'privacy'])->name('privacy');
Route::get('/disclaimer', [ServiceController::class, 'disclaimer'])->name('disclaimer');
Route::get('/refund-policy', [ServiceController::class, 'refund'])->name('refund');
Route::get('/compliance', [ServiceController::class, 'compliance'])->name('compliance');

// Reviews Routes
Route::get('/reviews', [\App\Http\Controllers\ReviewController::class, 'index'])->name('reviews');
Route::post('/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

// Cart Pages 
Route::post('/fetchConference', [CartController::class, 'fetchConference'])->name('fetchConference');

Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
Route::post('/cart/remove/{index}', [CartController::class, 'removeFromCart'])->name('cart.remove');

// Checkout 
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    
});
Route::get('/thankyou', function () {
    return view('pages.thankyou');
})->name('thankyou');
Route::get('/login', function () {
    return redirect()->route('user.login');
})->name('login');

// Newsletter 
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');
// web.php
Route::get('/remove-selected-package', [PackagesController::class, 'removeSelectedPackage'])->name('remove.selected.package');
Route::get('/package/checkout/{id}', [PackagesController::class, 'checkout'])->name('package.checkout');
Route::get('/package/paypal/{id}', [PackagesController::class, 'paypalCheckout'])->name('package.paypal');
Route::get('/package/success', [PackagesController::class, 'success'])->name('package.success');
Route::get('/package/cancel', [PackagesController::class, 'cancel'])->name('package.cancel');




// Route::get('/cart', function () {
//     return view('pages.cart');
// })->name('cart');



Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');

Route::get('/face-reading-remedy', function () {
    return view('pages.face-reading-remedy');
})->name('face-reading-remedy');

Route::get('/horoscope-remedy', function () {
    return view('pages.horoscope-remedy');
})->name('horoscope-remedy');

Route::get('/numerology-remedy', function () {
    return view('pages.numerology-remedy');
})->name('numerology-remedy');

Route::get('/palm-reading-remedy', function () {
    return view('pages.palm-reading-remedy');
})->name('palm-reading-remedy');

Route::get('/product-detail', function () {
    return view('pages.product-detail');
})->name('product-detail');



Route::get('/tantrik-remedy', function () {
    return view('pages.tantrik-remedy');
})->name('tantrik-remedy');

Route::get('/tantriks', function () {
    return view('pages.tantriks');
})->name('tantriks');

Route::get('/thankyou', function () {
    return view('pages.thankyou');
})->name('thankyou');


// Payment ROutes 

Route::get('/payment', [PaymentController::class, 'showPaymentForm'])->name('payments.payment');
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payments.process');


Route::get('/order-submit', [PaymentController::class, 'order_submit'])->name('order.submit');

// Horscrope ROutes 
Route::get('/select-star', function () {
    return view('pages.select-star');
})->name('select-star');
Route::post('/horoscope/store', [HoroscopeController::class, 'store'])->name('horoscope.store');
Route::get('/horoscope/details/{sign}', function ($sign) {
    return view('pages.horoscope-details', ['sign' => ucfirst($sign)]);
})->name('horoscope.details');
Route::get('/service/{id}', [ServiceController::class, 'show'])->name('pages.show');
Route::get('/service/{slug}', [ServiceController::class, 'show'])->name('pages.service');
// Route::get('/redirect-to-service/{id}', [HomeController::class, 'redirectToService'])->name('redirect.to.service');


// Admin Controller 

Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login']);


    

Route::get('forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
Route::post('forgot-password', [AdminAuthController::class, 'sendResetLink'])->name('admin.password.email');

Route::get('reset-password/{token}', [AdminAuthController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('reset-password', [AdminAuthController::class, 'resetPassword'])->name('admin.password.update');

    
    Route::middleware('admin')->group(function () {
        Route::get('dashboard', [AdminAuthController::class, 'showDashboard'])->name('admin.dashboard');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::get('profile', [AdminAuthController::class, 'showProfile'])->name('admin.profile');
        Route::post('profile/update', [AdminAuthController::class, 'updateProfile'])->name('admin.profile.update');

        // Routes for Professional Account Creation 
        
        // Create 
        Route::get('professional-account', [ProfessionalController::class, 'index'])->name('admin.professional-account.create');
        Route::post('professional-account', [ProfessionalController::class, 'store'])->name('admin.professional-account.store');

        // Edit 
        Route::get('professional-account/list', [ProfessionalController::class, 'list'])->name('admin.professional-account.list');
        Route::delete('professional-account/bulk-delete', [ProfessionalController::class, 'bulkDelete'])->name('admin.professional-account.bulk-delete');
        Route::get('professional-account/edit/{id}', [ProfessionalController::class, 'edit'])->name('admin.professional-account.edit');
        Route::post('professional-account/update/{id}', [ProfessionalController::class, 'update'])->name('admin.professional-account.update');

        Route::delete('professional-account/delete/{id}', [ProfessionalController::class, 'delete'])->name('admin.professional-account.delete');
        
        // Routes for Create Live Session Services 
        Route::get('live-session/list', [ServiceController::class, 'index'])->name('admin.live-session.list');
        Route::get('live-session/create', [ServiceController::class, 'create'])->name('admin.live-session.create');
        Route::post('/store', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/live-session/{id}/edit', [ServiceController::class, 'edit'])->name('admin.live-session.edit');
    Route::put('/live-session/{id}', [ServiceController::class, 'update'])->name('admin.live-session.update');
    Route::delete('/live-session/{id}', [ServiceController::class, 'destroy'])->name('admin.live-session.destroy');

         // Routes for Create Video Conference  Services
         Route::get('video-conference/list', [VideoConferenceController::class, 'index'])->name('admin.video-conference.list');
        Route::get('video-conference/create', [VideoConferenceController::class, 'showCreate'])->name('admin.video-conference.create');
        Route::post('video-conference/store', [VideoConferenceController::class, 'store'])->name('admin.video-conference.store');
        Route::get('video-conference/{id}/edit', [VideoConferenceController::class, 'edit'])->name('admin.video-conference.edit');
        Route::put('/update/{id}', [VideoConferenceController::class, 'update'])->name('admin.video-conference.update');
        Route::delete('/destroy/{id}', [VideoConferenceController::class, 'destroy'])->name('admin.video-conference.destroy');
       
        // Routes for Booking Session Inquiries
        Route::get('booking', [BookingController::class, 'showBookingtoAdmin'])->name('admin.booking.list');
        Route::get('booking/{id}/assign', [BookingController::class, 'showBookingAssign'])->name('admin.booking.assign');
        Route::post('booking/{id}/assign', [BookingController::class, 'assignBooking'])->name('admin.booking.assign.post');
        Route::delete('booking/{id}', [BookingController::class, 'destroy'])->name('admin.booking.destroy');


        // Users Show to admin

      
        Route::get('users', [UserController::class, 'showUsers'])->name('admin.users.list');
        Route::delete('users/bulk-delete', [UserController::class, 'bulkDeleteUsers'])->name('admin.users.bulk-delete');
        Route::get('users/edit/{id}', [UserController::class, 'editUser'])->name('admin.user.edit');
        Route::delete('users/delete/{id}', [UserController::class, 'deleteUser'])->name('admin.user.delete');
        Route::put('users/update/{id}', [UserController::class, 'updateUser'])->name('admin.user.update');

         // Calender show to admin 
      
        Route::get('calender/{service}', [CalenderController::class, 'showService'])->name('admin.calender.service');

          // Recordings show to admin 
      
      
        Route::get('recordings', [UserBookingInquries::class, 'recordShowAdmin'])->name('admin.recordings.list');

          // COntact inqueries show to admin 
      
      
        Route::get('inquries', [ContactController::class, 'list'])->name('admin.contact.list');
        Route::delete('/contact/bulk-delete', [ContactController::class, 'bulkDestroy'])->name('admin.contact.bulk-destroy');
        Route::delete('/contact/delete/{id}', [ContactController::class, 'destroy'])->name('admin.contact.destroy');

        // Packages Show to aadmin
         Route::get('packages', [PackagesController::class, 'list'])->name('admin.packages.list');
         Route::get('packages/create', [PackagesController::class, 'showCreate'])->name('admin.packages.create');
         Route::get('packages/edit/{id}', [PackagesController::class, 'edit'])->name('admin.packages.edit');
        Route::post('packages/update/{id}', [PackagesController::class, 'update'])->name('admin.packages.update');
        Route::post('packages/store', [PackagesController::class, 'store'])->name('admin.packages.store');
        Route::delete('packages/delete/{id}', [PackagesController::class, 'delete'])->name('admin.packages.delete');

         // Newsletter 
        Route::delete('/newsletter/{id}', [NewsletterController::class, 'destroy'])->name('admin.newsletter.destroy');
        Route::get('/newsletter', [NewsletterController::class, 'index'])->name('admin.newsletter.list');

        // Professional Applications Management
        Route::get('/professional-applications', [AdminAuthController::class, 'showProfessionalApplications'])->name('admin.professional-applications');
        Route::get('/professional-applications/{id}', [AdminAuthController::class, 'viewApplication'])->name('admin.professional-applications.view');
        Route::post('/professional-applications/{id}/approve', [AdminAuthController::class, 'approveApplication'])->name('admin.professional-applications.approve');
        Route::post('/professional-applications/{id}/reject', [AdminAuthController::class, 'rejectApplication'])->name('admin.professional-applications.reject');

        // Refund Requests Management
        Route::get('/refund-requests', [\App\Http\Controllers\RefundRequestController::class, 'index'])->name('admin.refund-requests.list');
        Route::get('/refund-requests/{id}', [\App\Http\Controllers\RefundRequestController::class, 'show'])->name('admin.refund-requests.view');
        Route::post('/refund-requests/{id}/approve', [\App\Http\Controllers\RefundRequestController::class, 'approve'])->name('admin.refund-requests.approve');
        Route::post('/refund-requests/{id}/reject', [\App\Http\Controllers\RefundRequestController::class, 'reject'])->name('admin.refund-requests.reject');



    });
});


// Professional Registration Routes
Route::get('/professional/register', [\App\Http\Controllers\ProfessionalRegistrationController::class, 'showRegistrationForm'])->name('professional.register');
Route::post('/professional/register', [\App\Http\Controllers\ProfessionalRegistrationController::class, 'register'])->name('professional.register.submit');

// professional auth routes 

Route::prefix('professional')->group(function () {
    Route::get('login', [ProfessionalAuthController::class, 'showLoginForm'])->name('professional.login');
    Route::post('login', [ProfessionalAuthController::class, 'login']);
    Route::post('logout', [ProfessionalAuthController::class, 'logout'])->name('professional.logout');

    Route::middleware('auth:professional')->group(function () {
        Route::get('dashboard', [ProfessionalAuthController::class, 'dashboard'])->name('professional.dashboard');
         // Profile info 
         Route::get('/profile', [ProfessionalAuthController::class, 'showProfile'])->name('professional.profile');
         Route::post('/profile/update', [ProfessionalAuthController::class, 'updateProfile'])->name('professional.profile.update');

        //  Booking Session Inqueries 
        Route::get('/bookings', [SessionInqueriesProfessional::class, 'showBooking'])->name('professional.booking.list');

        Route::get('/bookings/accept/{id}', [SessionInqueriesProfessional::class, 'acceptBooking'])->name('booking.accept');
        Route::get('/bookings/reject/{id}', [SessionInqueriesProfessional::class, 'rejectBooking'])->name('booking.reject');

        Route::get('live-meeting/{id}', [UserBookingInquries::class, 'meetProfessional'])->name('professional.booking.meet');
        Route::get('/recordings', [SessionInqueriesProfessional::class, 'recordList'])->name('professional.recordings.list');



    });

   
});

// User Routes 
    Route::post('/upload-recording', [UserBookingInquries::class, 'uploadRecording'])->name('user.booking.upload');
Route::prefix('user')->group(function () {
    Route::get('register', [UserAuthController::class, 'showRegisterForm'])->name('user.register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('user.register');

  

    Route::get('login', [UserAuthController::class, 'showLoginForm'])->name('user.login');
    Route::post('login', [UserAuthController::class, 'login']);

    Route::post('logout', [UserAuthController::class, 'logout'])->name('user.logout');

 

    // profile ROutes 

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
        Route::get('profile', [UserController::class, 'profile'])->name('user.profile');
        Route::post('profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');

        Route::get('bookings/', [UserBookingInquries::class, 'showUserBooking'])->name('user.booking.list');
        Route::get('my-orders/', [UserBookingInquries::class, 'showOrders'])->name('user.booking.order');
        // Route::get('live-meeting', [UserBookingInquries::class, 'meet'])->name('user.booking.meet');
        Route::get('live-meeting/{id}', [UserBookingInquries::class, 'meet'])->name('user.booking.meet');

        // Cancel and Reschedule Routes
        Route::get('booking/{id}/cancel-info', [UserBookingInquries::class, 'getCancelInfo'])->name('user.booking.cancel-info');
        Route::post('booking/{id}/cancel', [UserBookingInquries::class, 'cancelBooking'])->name('user.booking.cancel');
        Route::post('booking/{id}/reschedule', [UserBookingInquries::class, 'rescheduleBooking'])->name('user.booking.reschedule');
        Route::get('booking/{id}/available-slots', [UserBookingInquries::class, 'getAvailableSlots'])->name('user.booking.available-slots');
        
        // Withdrawal/Refund Request Route
        Route::post('booking/{id}/withdrawal-request', [UserBookingInquries::class, 'submitWithdrawalRequest'])->name('user.booking.withdrawal-request');

        Route::get('recordings', [UserBookingInquries::class, 'record'])->name('user.recordings.list');
    });
    

});

