<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\Wishlist;
use App\Services\User\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the user dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalOrders = Order::where('user_id', $user->id)->count();

        $totalPurchased = OrderItem::whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('payment_status', 'paid');
        })->count();

        $totalWishlisted = Wishlist::where('user_id', $user->id)->count();

        $recentPurchases = OrderItem::with(['project.category', 'order'])
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('payment_status', 'paid');
            })
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::withCount(['projects' => function ($q) {
            $q->where('status', 'published');
        }])->take(4)->get();

        $featuredProjects = Project::with('category')
            ->where('status', 'published')
            ->orderBy('featured', 'desc')
            ->latest()
            ->take(3)
            ->get();

        $data = [
            'user'              => $user,
            'profileCompletion' => $this->dashboardService->getProfileCompletion($user),
            'totalOrders'       => $totalOrders,
            'totalPurchased'    => $totalPurchased,
            'totalWishlisted'   => $totalWishlisted,
            'recentPurchases'   => $recentPurchases,
            'categories'        => $categories,
            'featuredProjects'  => $featuredProjects,
        ];

        return view('user.dashboard', $data);
    }
}