<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserAuthController extends Controller
{
    /**
     * Redirect the user to the Social Provider authentication page.
     */
    public function socialLogin(string $provider)
    {
        $allowedProviders = ['google', 'github'];

        if (!in_array(strtolower($provider), $allowedProviders)) {
            return redirect()->route('login')
                ->with('error', 'Unsupported social authentication provider.');
        }

        // If Laravel Socialite is installed and configured for this provider
        if (class_exists(\Laravel\Socialite\Facades\Socialite::class) && config("services.{$provider}.client_id")) {
            try {
                return \Laravel\Socialite\Facades\Socialite::driver($provider)->redirect();
            } catch (\Throwable $e) {
                Log::error("Social login redirect error for {$provider}: " . $e->getMessage());
                return redirect()->route('login')
                    ->with('error', "Unable to initialize {$provider} login. Please use email and password.");
            }
        }

        // Inform user if OAuth keys are not configured
        $providerName = ucfirst($provider);
        return redirect()->route('login')
            ->with('info', "{$providerName} Login is currently not configured. Please log in or register with your email and password.");
    }

    /**
     * Handle the callback from the Social Provider.
     */
    public function handleSocialCallback(string $provider)
    {
        if (!class_exists(\Laravel\Socialite\Facades\Socialite::class) || !config("services.{$provider}.client_id")) {
            return redirect()->route('login')
                ->with('info', 'Social authentication is not configured yet.');
        }

        try {
            $socialUser = \Laravel\Socialite\Facades\Socialite::driver($provider)->user();

            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // Create account if first time login
                $baseUsername = strtolower(Str::slug($socialUser->getName() ?: 'developer'));
                $username = $baseUsername . '_' . rand(100, 999);

                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . '_' . rand(100, 999);
                }

                $user = User::create([
                    'name'              => $socialUser->getName() ?: $socialUser->getNickname() ?: 'Developer',
                    'email'             => $socialUser->getEmail(),
                    'username'          => $username,
                    'password'          => bcrypt(Str::random(32)),
                    'email_verified_at' => now(),
                    'status'            => 'active',
                ]);
            }

            if ($user->is_suspended) {
                return redirect()->route('login')
                    ->with('error', 'Your account has been suspended. Please contact support.');
            }

            Auth::login($user, true);

            return redirect()->intended(route('dashboard'))
                ->with('status', 'Welcome back, ' . $user->name . '!');
        } catch (\Throwable $e) {
            Log::error("Social login callback error for {$provider}: " . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Social login was cancelled or encountered an error.');
        }
    }
}
