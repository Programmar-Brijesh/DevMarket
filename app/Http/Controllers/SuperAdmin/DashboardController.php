<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Download;
use App\Models\Order;
use App\Models\Project;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the Master SuperAdmin Control Center Dashboard.
     */
    public function index()
    {
        $totalAdmins      = Admin::count();
        $pendingAdminsCount = Admin::where('status', 'pending')->count();
        $pendingAdmins    = Admin::where('status', 'pending')->latest()->get();
        $totalUsers       = User::count();
        $totalProjects    = Project::count();
        $totalOrders      = Order::count();
        $totalRevenue     = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalDownloads   = Download::count();
        $totalCategories  = Category::count();

        $recentAdmins = Admin::latest()->take(5)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentUsers  = User::latest()->take(5)->get();
        $topProjects  = Project::withCount('downloads')->orderByDesc('downloads_count')->take(5)->get();

        $systemInfo = [
            'php_version'     => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_driver'       => config('database.default'),
            'mail_driver'     => config('mail.default'),
            'environment'     => app()->environment(),
        ];

        return view('superadmin.dashboard', compact(
            'totalAdmins',
            'pendingAdminsCount',
            'pendingAdmins',
            'totalUsers',
            'totalProjects',
            'totalOrders',
            'totalRevenue',
            'totalDownloads',
            'totalCategories',
            'recentAdmins',
            'recentOrders',
            'recentUsers',
            'topProjects',
            'systemInfo'
        ));
    }
}
