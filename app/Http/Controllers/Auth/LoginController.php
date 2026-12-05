<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\LoginService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class LoginController extends Controller
{
    public function __construct(
        private readonly LoginService $loginService
    ) {}

    /**
     * Show the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Process the login request.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        try {
            // Check credentials and account status via LoginService
            $this->loginService->authenticate(
                $request->validated('email'),
                $request->validated('password'),
                $request->boolean('remember'),
                $request->ip()
            );

            // Security: Regenerate session to prevent fixation
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('status', 'Welcome back to DevMarket!');

        } catch (ValidationException $e) {
            // Re-throw normal auth errors (e.g., wrong password, banned account)
            throw $e;
        } catch (Throwable $e) {
            
            // Intercept unverified emails and redirect to verification screen
            if ($e->getMessage() === LoginService::ERR_UNVERIFIED) {
                return redirect()->route('verification.notice')
                    ->with('unverified_email', $request->email)
                    ->with('error', 'Your email address is not verified. Please verify it to log in.');
            }

            Log::error('Login Error', ['message' => $e->getMessage()]);
            
            return back()->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'An unexpected system error occurred. Please try again.']);
        }
    }

    /**
     * Process the logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('status', 'You have been successfully logged out.');
    }
}