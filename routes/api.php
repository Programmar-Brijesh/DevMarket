<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RazorpayController;

/*
|--------------------------------------------------------------------------
| API Routes for Razorpay Integration
|--------------------------------------------------------------------------
|
| Step 1: POST /api/create-order -> Create Razorpay Order
| Step 3: POST /api/verify-payment -> Verify Razorpay Payment Signature
|
*/

Route::post('/create-order', [RazorpayController::class, 'createOrder'])->name('api.razorpay.create-order');
Route::post('/verify-payment', [RazorpayController::class, 'verifyPayment'])->name('api.razorpay.verify-payment');

// Aliases
Route::post('/razorpay/create-order', [RazorpayController::class, 'createOrder']);
Route::post('/razorpay/verify-payment', [RazorpayController::class, 'verifyPayment']);
