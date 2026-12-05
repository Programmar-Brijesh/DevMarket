<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * Show the email verification notice.
     */
    public function notice()
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('admin.pending');
        }

        return view('admin.auth.verify-email');
    }

    /**
     * Handle an incoming email verification request.
     */
    public function verify(Request $request, $id, $hash)
    {
        $admin = \App\Models\Admin::findOrFail($id);

        if (!hash_equals(sha1($admin->getEmailForVerification()), $hash)) {
            abort(403, 'Invalid verification link.');
        }

        if (!$admin->hasVerifiedEmail()) {
            $admin->markEmailAsVerified();
            event(new Verified($admin));
        }

        // Log them in if not already
        if (!Auth::guard('admin')->check()) {
            Auth::guard('admin')->login($admin);
        }

        return redirect()->route('admin.pending')
            ->with('success', 'Email verified! Your account is now awaiting SuperAdmin approval.');
    }

    /**
     * Resend the email verification notification.
     */
    public function resend(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('admin.pending');
        }

        $admin->sendEmailVerificationNotification();

        return back()->with('success', 'Verification link sent to ' . $admin->email);
    }

    /**
     * Show the "pending SuperAdmin approval" screen.
     */
    public function pending()
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->is_active) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.pending', compact('admin'));
    }
}
