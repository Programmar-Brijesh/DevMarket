<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = Auth::user();
        $totalOrders = \App\Models\Order::where('user_id', $user->id)->count();
        $totalPurchased = \App\Models\OrderItem::whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('payment_status', 'paid');
        })->count();
        $totalWishlisted = \App\Models\Wishlist::where('user_id', $user->id)->count();

        // Calculate profile completion percentage
        $fields = [$user->name, $user->email, $user->username, $user->phone, $user->avatar];
        $filled = array_filter($fields, fn($val) => !empty($val));
        $profileCompletion = round((count($filled) / count($fields)) * 100);

        return view('user.profile', compact('user', 'totalOrders', 'totalPurchased', 'totalWishlisted', 'profileCompletion'));
    }
    public function edit(): View
    {
        return view('user.profile.edit', [
            'user' => Auth::user(),
        ]);
    }
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
        if ($request->remove_avatar && $user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
        }
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request
                ->file('avatar')
                ->store('avatars', 'public');
        }
        $user->update($validated);
        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile updated successfully.');
    }
    public function editPassword()
    {
        return view('user.profile.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],

            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ]);

        $user = auth()->user();

        if (! Hash::check($request->current_password, $user->password)) {

            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\PasswordChangedMail($user, $request->ip()));
        } catch (\Throwable $e) {
            logger()->error('Password changed email error: ' . $e->getMessage());
        }

        \App\Models\AppNotification::send(
            $user->id,
            'Security Alert: Password Changed',
            'Your account password was updated successfully.',
            'warning',
            route('profile.security')
        );

        return redirect()
            ->route('profile.show')
            ->with('success', 'Password updated successfully.');
    }

    public function security()
    {
        return view('user.profile.security', [
            'user' => auth()->user(),
        ]);
    }
    public function support()
    {
        return view('user.support', [
            'user' => auth()->user(),
        ]);
    }

    public function settings()
    {
        return view('user.settings', [
            'user' => auth()->user(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'theme' => ['nullable', 'string', 'in:system,light,dark'],
            'language' => ['nullable', 'string', 'in:en,hi,es'],
            'email_notifications' => ['nullable', 'boolean'],
        ]);

        $updateData = [];
        if ($request->has('theme')) {
            $updateData['theme_preference'] = $validated['theme'];
        }
        if ($request->has('language')) {
            $updateData['language_preference'] = $validated['language'];
        }
        if ($request->has('email_notifications')) {
            $updateData['email_notifications'] = $request->boolean('email_notifications');
        }

        if (!empty($updateData)) {
            $user->update($updateData);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully.',
                'user' => $user,
            ]);
        }

        return redirect()->route('settings')->with('success', 'Settings updated successfully.');
    }


    public function downloads()
    {
        $user = auth()->user();
        $orders = \App\Models\Order::with(['items.project.category'])
            ->where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->latest()
            ->get();

        $pendingOrders = \App\Models\Order::with(['items.project.category'])
            ->where('user_id', $user->id)
            ->where('payment_status', 'pending')
            ->latest()
            ->get();

        $purchasedItems = \App\Models\OrderItem::with(['project.category', 'order'])
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('payment_status', 'paid');
            })
            ->latest()
            ->get();

        return view('user.downloads', compact('user', 'orders', 'pendingOrders', 'purchasedItems'));
    }
}

