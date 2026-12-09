<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminReturnController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/categories/{slug}', [ProductController::class, 'category'])->name('category.show');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');

use App\Http\Controllers\OtpVerificationController;

/*
|--------------------------------------------------------------------------
| Authentication Routes & OTP Verification
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration Multi-Step OTP Verification (Dual-Channel)
Route::get('/verify-email', [OtpVerificationController::class, 'showEmailVerification'])->name('verification.email');
Route::post('/verify-email', [OtpVerificationController::class, 'verifyEmail'])->name('verification.email.submit');
Route::post('/verify-email/resend', [OtpVerificationController::class, 'resendEmailOtp'])->name('verification.email.resend');

Route::get('/verify-mobile', [OtpVerificationController::class, 'showMobileVerification'])->name('verification.mobile');
Route::post('/verify-mobile', [OtpVerificationController::class, 'verifyMobile'])->name('verification.mobile.submit');
Route::post('/verify-mobile/resend', [OtpVerificationController::class, 'resendMobileOtp'])->name('verification.mobile.resend');

// Login Multi-Step OTP Verification (Dual-Channel: Step 1 Email -> Step 2 Mobile)
Route::get('/login/verify-email', [OtpVerificationController::class, 'showLoginVerifyEmail'])->name('login.verify.email');
Route::post('/login/verify-email', [OtpVerificationController::class, 'submitLoginVerifyEmail'])->name('login.verify.email.submit');
Route::post('/login/verify-email/resend', [OtpVerificationController::class, 'resendLoginEmailOtp'])->name('login.verify.email.resend');

Route::get('/login/verify-mobile', [OtpVerificationController::class, 'showLoginVerifyMobile'])->name('login.verify.mobile');
Route::post('/login/verify-mobile', [OtpVerificationController::class, 'submitLoginVerifyMobile'])->name('login.verify.mobile.submit');
Route::post('/login/verify-mobile/resend', [OtpVerificationController::class, 'resendLoginMobileOtp'])->name('login.verify.mobile.resend');

Route::get('/login/enroll-mobile', [OtpVerificationController::class, 'showEnrollMobile'])->name('login.enroll.mobile');
Route::post('/login/enroll-mobile', [OtpVerificationController::class, 'submitEnrollMobile'])->name('login.enroll.mobile.submit');

// Legacy routes redirection & backward compatibility
Route::get('/login/otp', [OtpVerificationController::class, 'showOtpLogin'])->name('login.otp');
Route::post('/login/otp', [OtpVerificationController::class, 'sendLoginOtp'])->name('login.otp.send');
Route::get('/login/otp/verify', [OtpVerificationController::class, 'showVerifyLoginOtp'])->name('login.otp.verify');
Route::post('/login/otp/verify', [OtpVerificationController::class, 'verifyLoginOtp'])->name('login.otp.verify.submit');
Route::post('/login/otp/resend', [OtpVerificationController::class, 'resendLoginOtp'])->name('login.otp.resend');

// Authenticated Contact Verification Notices (for existing accounts missing email/mobile verification)
Route::middleware('auth')->group(function () {
    Route::get('/verify-contact/email', [OtpVerificationController::class, 'showUserEmailNotice'])->name('user.verify.email.notice');
    Route::post('/verify-contact/email/send', [OtpVerificationController::class, 'sendUserEmailOtp'])->name('user.verify.email.send');
    Route::post('/verify-contact/email', [OtpVerificationController::class, 'verifyUserEmail'])->name('user.verify.email.submit');

    Route::get('/verify-contact/phone', [OtpVerificationController::class, 'showUserPhoneNotice'])->name('user.verify.phone.notice');
    Route::post('/verify-contact/phone/send', [OtpVerificationController::class, 'sendUserPhoneOtp'])->name('user.verify.phone.send');
    Route::post('/verify-contact/phone', [OtpVerificationController::class, 'verifyUserPhone'])->name('user.verify.phone.submit');

    Route::post('/account/verify-contact-change', [ProfileController::class, 'verifyContactChange'])->name('account.verify.contact.change');
});

/*
|--------------------------------------------------------------------------
| Shopping Cart Routes
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/items/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/items/{id}', [CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/badge', [CartController::class, 'badge'])->name('badge');
});

/*
|--------------------------------------------------------------------------
| Checkout & Razorpay Routes (Protected by contact verification)
|--------------------------------------------------------------------------
*/
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->middleware(['auth', 'verified.contacts'])->name('index');
    Route::post('/', [CheckoutController::class, 'pay'])->middleware(['auth', 'verified.contacts'])->name('pay');
    Route::any('/verify-payment', [CheckoutController::class, 'verifyPayment'])->name('verify-payment');
    Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
    Route::get('/failure/{order}', [CheckoutController::class, 'failure'])->name('failure');
});

/*
|--------------------------------------------------------------------------
| Customer Account & Orders (Auth & Dual-Channel Verified Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified.contacts'])->group(function () {
    Route::get('/account', [ProfileController::class, 'index'])->name('account.profile');
    Route::put('/account/profile', [ProfileController::class, 'update'])->name('account.profile.update');
    Route::put('/account/password', [ProfileController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/account/addresses', [ProfileController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses', [ProfileController::class, 'storeAddress'])->name('account.addresses.store');
    Route::delete('/account/addresses/{id}', [ProfileController::class, 'deleteAddress'])->name('account.addresses.delete');
    Route::post('/account/addresses/{id}/default', [ProfileController::class, 'setDefaultAddress'])->name('account.addresses.default');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/retry', [OrderController::class, 'retry'])->name('orders.retry');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

/*
|--------------------------------------------------------------------------
| Administrator Panel (Auth, Dual-Channel Verified & Admin Protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'verified.contacts', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Product Management
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Category Management
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Order Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    // Return & Refund Logs Management
    Route::get('/returns', [AdminReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/{id}', [AdminReturnController::class, 'show'])->name('returns.show');

    // Payment Management
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    // User Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
});