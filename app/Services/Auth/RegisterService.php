<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Events\Registered;
use Exception;

readonly class RegisterService
{
    /**
     * Handle the user registration logic.
     *
     * @param array $validatedData
     * @return User
     * @throws Exception
     */
    public function registerUser(array $validatedData): User
    {
        try {
            DB::beginTransaction();

            // The 'hashed' cast on the User model handles the Hash::make() automatically
            $user = User::create([
                'name'     => $validatedData['name'],
                'email'    => $validatedData['email'],
                'username' => $validatedData['username'] ?? null,
                'phone'    => $validatedData['phone'] ?? null,
                'password' => $validatedData['password'], 
            ]);

            Log::info('User Created', ['user_id' => $user->id, 'email' => $user->email]);

            // Triggers standard MustVerifyEmail notification
            event(new Registered($user));

            // Dispatch Welcome email and in-app notification
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeUserMail($user));
            } catch (\Throwable $e) {
                Log::error('Welcome mail error: ' . $e->getMessage());
            }

            \App\Models\AppNotification::send(
                $user->id,
                'Welcome to ProjectHub!',
                'Thank you for joining ProjectHub Marketplace. Explore premium digital assets.',
                'info',
                route('marketplace.index')
            );

            DB::commit();

            return $user;

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Registration Failed', [
                'error' => $e->getMessage(),
                'email' => $validatedData['email'] ?? 'N/A'
            ]);
            
            throw $e;
        }
    }
}