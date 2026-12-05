<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;

class ReportController extends Controller
{
    /**
     * Display seller sales & financial analytics reports.
     */
    public function index()
    {
        $adminId = auth('admin')->id();

        $sellerOrderItems = OrderItem::whereHas('project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->whereHas('order', function ($q) {
            $q->where('payment_status', 'paid');
        });

        $grossRevenue = (float)$sellerOrderItems->sum('price');
        $totalOrdersCount = Order::whereHas('items.project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->where('payment_status', 'paid')->count();

        $averageOrderValue = $totalOrdersCount > 0 ? ($grossRevenue / $totalOrdersCount) : 0;

        $topSellingProjects = OrderItem::whereHas('project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->selectRaw('project_id, COUNT(*) as sales_count, SUM(price) as total_earned')
            ->with('project.category')
            ->groupBy('project_id')
            ->orderByDesc('sales_count')
            ->take(5)
            ->get();

        $categorySales = Category::withCount(['projects' => function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        }])->get();

        return view('admin.reports.index', compact(
            'grossRevenue',
            'totalOrdersCount',
            'averageOrderValue',
            'topSellingProjects',
            'categorySales'
        ));
    }
}
