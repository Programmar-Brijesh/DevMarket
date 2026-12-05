<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsActive
{
    /**
     * Handle an incoming request.
     * Redirect pending/suspended admins away from Seller Studio.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        // If email not verified, redirect to verify notice
        if (!$admin->hasVerifiedEmail()) {
            return redirect()->route('admin.verification.notice');
        }

        // If pending approval
        if ($admin->status === 'pending') {
            return redirect()->route('admin.pending');
        }

        // If suspended
        if ($admin->status === 'suspended') {
            auth('admin')->logout();
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Your seller account has been suspended. Contact support.']);
        }

        return $next($request);
    }
}
