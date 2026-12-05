<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\WishlistController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DownloadController;

Route::redirect('/', '/home');
Route::get('/home', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Public Marketplace & Project Detail Routes
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/projects/{slug}', [MarketplaceController::class, 'show'])->name('projects.show');
Route::get('/sellers/{seller}', [\App\Http\Controllers\SellerController::class, 'show'])->name('seller.show');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/auth/{provider}', [UserAuthController::class, 'socialLogin'])->name('social.login');
    Route::get('/auth/{provider}/callback', [UserAuthController::class, 'handleSocialCallback'])->name('social.callback');
});

// Custom Public Email Verification Routes
Route::get('/email/verify', [VerificationController::class, 'showNotice'])->name('verification.notice');
Route::post('/email/verification-notification', [VerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');

// Authenticated & Verified Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->withoutMiddleware('verified')->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/profile/security', [ProfileController::class, 'security'])->name('profile.security');

    // Wishlist Routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{project}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // User Orders Routes
    Route::get('/user/orders', [UserOrderController::class, 'index'])->name('user.orders.index');
    Route::get('/user/orders/{id}', [UserOrderController::class, 'show'])->name('user.orders.show');

    // User Notifications Routes
    Route::get('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\User\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/clear-all', [\App\Http\Controllers\User\NotificationController::class, 'destroyAll'])->name('notifications.clear-all');

    // Customer Downloads, Support & Settings
    Route::get('/downloads', [ProfileController::class, 'downloads'])->name('downloads');
    Route::get('/downloads/file/{orderItem}', [DownloadController::class, 'downloadFile'])->name('download.file');
    Route::get('/support', [\App\Http\Controllers\User\InquiryController::class, 'index'])->name('support');
    Route::get('/support/unread-status', [\App\Http\Controllers\User\InquiryController::class, 'unreadStatus'])->name('support.unread-status');
    Route::post('/support', [\App\Http\Controllers\User\InquiryController::class, 'store'])->name('support.store');
    Route::post('/support/inquiries/{inquiry}/reply', [\App\Http\Controllers\User\InquiryController::class, 'reply'])->name('support.reply');
    Route::get('/support/inquiries/{inquiry}/fetch-messages', [\App\Http\Controllers\User\InquiryController::class, 'fetchMessages'])->name('support.fetch-messages');
    Route::post('/support/inquiries/{inquiry}/mark-seen', [\App\Http\Controllers\User\InquiryController::class, 'markSeen'])->name('support.mark-seen');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::post('/settings', [ProfileController::class, 'updateSettings'])->name('settings.update');

    // Checkout & Order Execution
    Route::get('/checkout/{slug}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{slug}', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/orders/{id}/success', [CheckoutController::class, 'success'])->name('orders.success');

    // Razorpay Web Checkout Endpoints
    Route::post('/checkout/razorpay/create-order', [\App\Http\Controllers\RazorpayController::class, 'createOrder'])->name('checkout.razorpay.create-order');
    Route::post('/checkout/razorpay/verify', [\App\Http\Controllers\RazorpayController::class, 'verifyPayment'])->name('checkout.razorpay.verify');
});
