<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:32', 'alpha_dash', 'unique:admins'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:admins'],
            'password' => ['required', 'confirmed', Password::defaults()->min(8)->mixedCase()->numbers()],
        ]);

        $admin = Admin::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status'   => 'pending', // must be approved by SuperAdmin
        ]);

        // Fire Registered event to trigger email verification
        event(new Registered($admin));

        // Log them in temporarily so they can verify email
        Auth::guard('admin')->login($admin);

        return redirect()->route('admin.verification.notice')
            ->with('info', 'Please verify your email address to continue.');
    }
}