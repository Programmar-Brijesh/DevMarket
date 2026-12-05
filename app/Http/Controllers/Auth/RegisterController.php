<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    public function __construct(
        private readonly RegisterService $registerService
    ) {}

    /**
     * Show the registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        Log::info('Registration Started', ['ip' => $request->ip()]);

        try {
            $user = $this->registerService->registerUser($request->validated());

            Log::info('Registration Success', ['user_id' => $user->id]);

            // DO NOT log the user in automatically. 
            // Pass the email to the session so the Verify Email page knows who to resend to.
            return redirect()->route('verification.notice')
                ->with('unverified_email', $user->email)
                ->with('status', 'Account created successfully! Please check your email to verify your account.');

        } catch (Throwable $e) {
            Log::error('Registration Error', ['message' => $e->getMessage()]);
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['error' => 'An unexpected error occurred during registration. Please try again.']);
        }
    }
}