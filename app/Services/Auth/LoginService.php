<?php

declare(strict_types=1);

namespace App\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

readonly class LoginService
{
    /**
     * User ko authenticate karne ka logic.
     *
     * @throws ValidationException
     */
    public function authenticate(string $email, string $password, bool $remember): void
    {
        // Auth::attempt check karega email aur password database se
        $credentials = [
            'email' => $email,
            'password' => $password,
        ];

        if (! Auth::attempt($credentials, $remember)) {
            // Agar credentials galat hain, toh wapas form par error bhejenge
            // Jo aapke @error('email') block mein dikhega
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }
    }
}