<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    /**
     * Display seller account settings (password, email).
     */
    public function index()
    {
        $admin = auth('admin')->user();
        return view('admin.settings.index', compact('admin'));
    }

    /**
     * Update seller account & password.
     */
    public function update(Request $request)
    {
        $admin = auth('admin')->user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $admin->name  = $validated['name'];
        $admin->email = $validated['email'];

        if ($request->filled('password')) {
            $admin->password = bcrypt($validated['password']);
        }

        $admin->save();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Account details updated successfully!');
    }

    /**
     * Display the seller brand/profile edit page.
     */
    public function profile()
    {
        $admin = auth('admin')->user();
        return view('admin.profile.index', compact('admin'));
    }

    /**
     * Update seller brand/profile (avatar, headline, contact, bio, social links, website).
     */
    public function updateProfile(Request $request)
    {
        $admin = auth('admin')->user();

        $validated = $request->validate([
            'name'     => 'sometimes|required|string|max:255',
            'headline' => 'nullable|string|max:255',
            'phone'    => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'bio'      => 'nullable|string|max:1000',
            'website'  => 'nullable|url|max:255',
            'github'   => 'nullable|string|max:255',
            'twitter'  => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if (isset($validated['name'])) {
            $admin->name = $validated['name'];
        }

        if ($request->hasFile('avatar')) {
            // Delete old avatar file if exists
            if ($admin->avatar && !str_starts_with($admin->avatar, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($admin->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $admin->avatar = $path;
        } elseif ($request->boolean('remove_avatar')) {
            if ($admin->avatar && !str_starts_with($admin->avatar, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($admin->avatar);
            }
            $admin->avatar = null;
        }

        $admin->headline = $validated['headline'] ?? null;
        $admin->phone    = $validated['phone'] ?? null;
        $admin->location = $validated['location'] ?? null;
        $admin->bio      = $validated['bio'] ?? null;
        $admin->website  = $validated['website'] ?? null;
        $admin->github   = $validated['github'] ?? null;
        $admin->twitter  = $validated['twitter'] ?? null;
        $admin->linkedin = $validated['linkedin'] ?? null;

        $admin->save();

        return redirect()->route('admin.profile.index')
            ->with('success', 'Seller profile details updated successfully!');
    }

    /**
     * Display the seller payment setup page (UPI QR code & UPI ID).
     */
    public function paymentSetup()
    {
        $admin = auth('admin')->user();
        return view('admin.payment_setup.index', compact('admin'));
    }

    /**
     * Update seller UPI payment credentials.
     */
    public function updatePaymentSetup(Request $request)
    {
        $admin = auth('admin')->user();

        $validated = $request->validate([
            'upi_id'               => 'required|string|max:255',
            'upi_name'             => 'required|string|max:255',
            'payment_instructions' => 'nullable|string|max:1000',
            'upi_qr_code'          => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
        ]);

        if ($request->hasFile('upi_qr_code')) {
            if ($admin->upi_qr_code && !str_starts_with($admin->upi_qr_code, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($admin->upi_qr_code);
            }
            $path = $request->file('upi_qr_code')->store('upi_qrs', 'public');
            $admin->upi_qr_code = $path;
        }

        $admin->upi_id               = $validated['upi_id'];
        $admin->upi_name             = $validated['upi_name'];
        $admin->payment_instructions = $validated['payment_instructions'];
        $admin->save();

        return redirect()->route('admin.payment-setup.index')
            ->with('success', 'UPI Payment Details & QR Code updated successfully!');
    }
}
