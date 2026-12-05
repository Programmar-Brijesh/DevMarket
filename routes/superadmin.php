<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SuperAdmin\Auth\LoginController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\AdminManagementController;
use App\Http\Controllers\SuperAdmin\SystemControlController;
use App\Http\Controllers\SuperAdmin\MailSettingController;

use App\Http\Controllers\SuperAdmin\SuperAdminProjectController;

use App\Http\Controllers\SuperAdmin\SuperAdminCategoryController;
use App\Http\Controllers\SuperAdmin\SuperAdminUserController;
use App\Http\Controllers\SuperAdmin\SuperAdminDownloadController;
use App\Http\Controllers\SuperAdmin\SuperAdminPlatformSettingController;

Route::name('superadmin.')->group(function () {

    Route::middleware('guest:superadmin')->group(function () {

        Route::get('login', [LoginController::class, 'showLoginForm'])
            ->name('login');

        Route::post('login', [LoginController::class, 'login'])
            ->name('login.submit');
    });

    Route::middleware('auth:superadmin')->group(function () {

        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Admin Accounts Management (including show & scammer block)
        Route::resource('admins', AdminManagementController::class)->except(['create', 'edit']);
        Route::patch('admins/{admin}/approve', [AdminManagementController::class, 'approve'])->name('admins.approve');
        Route::patch('admins/{admin}/reject', [AdminManagementController::class, 'reject'])->name('admins.reject');
        Route::patch('admins/{admin}/toggle-block', [AdminManagementController::class, 'toggleBlock'])->name('admins.toggle-block');

        // Marketplace Categories Management
        Route::resource('categories', SuperAdminCategoryController::class)->except(['create', 'show', 'edit']);

        // Marketplace Customers / Users Management & Scammer Block
        Route::get('users', [SuperAdminUserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [SuperAdminUserController::class, 'destroy'])->name('users.destroy');
        Route::patch('users/{user}/toggle-block', [SuperAdminUserController::class, 'toggleBlock'])->name('users.toggle-block');

        // Platform Live Activity Log Center
        Route::get('activities', [\App\Http\Controllers\SuperAdmin\ActivityLogController::class, 'index'])->name('activities.index');

        // Master Inquiries & Support Control Center
        Route::get('inquiries', [\App\Http\Controllers\SuperAdmin\SuperAdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [\App\Http\Controllers\SuperAdmin\SuperAdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::post('inquiries/{inquiry}/reply', [\App\Http\Controllers\SuperAdmin\SuperAdminInquiryController::class, 'reply'])->name('inquiries.reply');

        // Download Audit Logs
        Route::get('downloads', [SuperAdminDownloadController::class, 'index'])->name('downloads.index');

        // Platform System Settings
        Route::get('settings/platform', [SuperAdminPlatformSettingController::class, 'index'])->name('settings.platform');
        Route::put('settings/platform', [SuperAdminPlatformSettingController::class, 'update'])->name('settings.platform.update');

        // Project Submissions Verification & Control
        Route::get('projects', [SuperAdminProjectController::class, 'index'])->name('projects.index');
        Route::post('projects/{project}/approve', [SuperAdminProjectController::class, 'approve'])->name('projects.approve');
        Route::post('projects/{project}/reject', [SuperAdminProjectController::class, 'reject'])->name('projects.reject');
        Route::post('projects/{project}/toggle-status', [SuperAdminProjectController::class, 'toggleStatus'])->name('projects.toggle-status');
        Route::delete('projects/{project}', [SuperAdminProjectController::class, 'destroy'])->name('projects.destroy');

        // System Control Center & Cache Operations
        Route::get('system', [SystemControlController::class, 'index'])->name('system.index');
        Route::post('system/clear-cache', [SystemControlController::class, 'clearCache'])->name('system.clear-cache');

        // SMTP Email Settings & Test Email Dispatch
        Route::get('mail-settings', [MailSettingController::class, 'index'])->name('mail-settings.index');
        Route::match(['post', 'put'], 'mail-settings', [MailSettingController::class, 'update'])->name('mail-settings.update');
        Route::post('mail-settings/test', [MailSettingController::class, 'sendTestMail'])->name('mail-settings.test');

        Route::match(['get', 'post'], 'logout', [LoginController::class, 'logout'])->name('logout');
    });
});
