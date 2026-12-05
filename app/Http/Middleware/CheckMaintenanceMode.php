<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     * Check if platform maintenance mode is enabled in Platform Settings.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isMaintenance = Setting::get('maintenance_mode', '0') === '1';

        if ($isMaintenance) {
            // Bypass maintenance mode for SuperAdmin control routes, Admin routes, or logged-in SuperAdmin
            if ($request->is('superadmin*') || $request->is('admin*') || auth('superadmin')->check()) {
                return $next($request);
            }

            // Return 503 Maintenance page for public website visitors
            return response()->view('errors.503', [], 503);
        }

        return $next($request);
    }
}
