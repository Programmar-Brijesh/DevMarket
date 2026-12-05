<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\RegisterController;
use App\Http\Controllers\Admin\Auth\VerificationController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DownloadLogController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Models\Order;
use App\Models\Project;

Route::name('admin.')->group(function () {

    // ──────────────────────────────────────────────────────────
    // GUEST ROUTES (login, register)
    // ──────────────────────────────────────────────────────────
    Route::middleware('guest:admin')->group(function () {

        Route::get('login', [LoginController::class, 'showLoginForm'])
            ->name('login');

        Route::post('login', [LoginController::class, 'login'])
            ->name('login.submit');

        Route::get('register', [RegisterController::class, 'showRegistrationForm'])
            ->name('register');

        Route::post('register', [RegisterController::class, 'register'])
            ->name('register.submit');
    });

    // ──────────────────────────────────────────────────────────
    // EMAIL VERIFICATION (authenticated but may be pending)
    // ──────────────────────────────────────────────────────────
    Route::middleware('auth:admin')->group(function () {
        Route::get('email/verify', [VerificationController::class, 'notice'])
            ->name('verification.notice');

        Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
            ->middleware('signed')
            ->name('verification.verify');

        Route::post('email/verification-notification', [VerificationController::class, 'resend'])
            ->middleware('throttle:6,1')
            ->name('verification.send');

        // Pending approval waiting screen
        Route::get('pending', [VerificationController::class, 'pending'])
            ->name('pending');
    });

    // ──────────────────────────────────────────────────────────
    // SELLER STUDIO (auth + active status required)
    // ──────────────────────────────────────────────────────────
    Route::middleware(['auth:admin', 'admin.active'])->group(function () {

        Route::get('dashboard', function () {
            $adminId = auth('admin')->id();

            $totalProjects   = Project::where('admin_id', $adminId)->count();
            $approvedProjects = Project::where('admin_id', $adminId)->where('approval_status', 'approved')->count();
            $pendingProjects  = Project::where('admin_id', $adminId)->where('approval_status', 'pending')->count();

            $sellerOrderItems = \App\Models\OrderItem::whereHas('project', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid');
            });

            $totalOrders = Order::whereHas('items.project', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('payment_status', 'paid')->count();

            $totalRevenue   = (float) $sellerOrderItems->sum('price');
            $recentProjects = Project::where('admin_id', $adminId)->with('category')->latest()->take(5)->get();
            $recentOrders   = Order::whereHas('items.project', function ($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->with('user')->latest()->take(5)->get();

            return view('admin.dashboard', compact(
                'totalProjects',
                'approvedProjects',
                'pendingProjects',
                'totalOrders',
                'totalRevenue',
                'recentProjects',
                'recentOrders'
            ));
        })->name('dashboard');

        // Seller Project Resource Routes
        Route::resource('projects', ProjectController::class);

        // Seller Orders Routes & Verification Actions
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
        Route::post('orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');

        // Seller Audit Downloads Log
        Route::get('downloads', [DownloadLogController::class, 'index'])->name('downloads.index');

        // Seller Financial Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

        // Seller Brand Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        // Seller Profile (bio, social links, brand info)
        Route::get('profile', [SettingController::class, 'profile'])->name('profile.index');
        Route::put('profile', [SettingController::class, 'updateProfile'])->name('profile.update');

        // Seller UPI Payment Setup
        Route::get('payment-setup', [SettingController::class, 'paymentSetup'])->name('payment-setup.index');
        Route::put('payment-setup', [SettingController::class, 'updatePaymentSetup'])->name('payment-setup.update');

        // Seller Customer Inquiries
        Route::get('inquiries', [\App\Http\Controllers\Admin\AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [\App\Http\Controllers\Admin\AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::post('inquiries/{inquiry}/reply', [\App\Http\Controllers\Admin\AdminInquiryController::class, 'reply'])->name('inquiries.reply');

        Route::match(['get', 'post'], 'logout', [LoginController::class, 'logout'])->name('logout');
    });
});