<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SystemControlController extends Controller
{
    /**
     * Display System Control Center & Operations.
     */
    public function index()
    {
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_os' => PHP_OS_FAMILY,
            'database_driver' => config('database.default'),
            'cache_driver' => config('cache.default'),
        ];

        return view('superadmin.system.index', compact('systemInfo'));
    }

    /**
     * Clear application cache.
     */
    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');

        return redirect()->route('superadmin.system.index')
            ->with('success', 'Application cache, views, and routes cleared successfully!');
    }
}
