<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Download;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        // Aggregate real-time platform activities across all modules
        $recentUsers = User::latest()->take(10)->get();
        $recentAdmins = Admin::latest()->take(10)->get();
        $recentOrders = Order::with(['user', 'items.project'])->latest()->take(10)->get();
        $recentProjects = Project::with(['admin', 'category'])->latest()->take(10)->get();
        $recentInquiries = Inquiry::with(['user', 'admin', 'project'])->latest()->take(10)->get();
        $recentDownloads = Download::with(['user', 'orderItem.project'])->latest()->take(10)->get();

        // Build a merged chronological live timeline
        $timeline = collect();

        foreach ($recentOrders as $o) {
            $timeline->push([
                'id'          => 'order_' . $o->id,
                'type'        => 'Order',
                'title'       => "Order #{$o->order_number} ({$o->payment_status})",
                'description' => "Buyer: " . ($o->user?->name ?? 'Guest') . ($o->transaction_id ? " | UTR: {$o->transaction_id}" : " | \${$o->total_amount}"),
                'url'         => route('superadmin.inquiries.index'),
                'icon'        => 'bi-cart-check-fill',
                'color'       => $o->payment_status === 'paid' ? 'success' : ($o->payment_status === 'pending' ? 'warning' : 'danger'),
                'time_ago'    => $o->created_at->diffForHumans(),
                'created_at'  => $o->created_at,
            ]);
        }

        foreach ($recentInquiries as $inq) {
            $timeline->push([
                'id'          => 'inquiry_' . $inq->id,
                'type'        => 'Support Ticket',
                'title'       => "Inquiry: {$inq->subject}",
                'description' => "From {$inq->name} | Target: " . ucfirst($inq->target_type),
                'url'         => route('superadmin.inquiries.show', $inq->id),
                'icon'        => 'bi-chat-square-dots-fill',
                'color'       => 'info',
                'time_ago'    => $inq->created_at->diffForHumans(),
                'created_at'  => $inq->created_at,
            ]);
        }

        foreach ($recentProjects as $p) {
            $timeline->push([
                'id'          => 'project_' . $p->id,
                'type'        => 'Project Submission',
                'title'       => "Project: {$p->title}",
                'description' => "Seller: " . ($p->admin?->name ?? 'Platform') . " | Status: " . ucfirst($p->approval_status),
                'url'         => route('superadmin.projects.index'),
                'icon'        => 'bi-box-seam-fill',
                'color'       => 'warning',
                'time_ago'    => $p->created_at->diffForHumans(),
                'created_at'  => $p->created_at,
            ]);
        }

        foreach ($recentUsers as $u) {
            $timeline->push([
                'id'          => 'user_' . $u->id,
                'type'        => 'User Joined',
                'title'       => "Customer Registered: {$u->name}",
                'description' => "Email: {$u->email} | Status: " . ucfirst($u->status ?? 'active'),
                'url'         => route('superadmin.users.index'),
                'icon'        => 'bi-person-plus-fill',
                'color'       => 'primary',
                'time_ago'    => $u->created_at->diffForHumans(),
                'created_at'  => $u->created_at,
            ]);
        }

        foreach ($recentAdmins as $a) {
            $timeline->push([
                'id'          => 'admin_' . $a->id,
                'type'        => 'Seller Registered',
                'title'       => "Seller Account: {$a->name}",
                'description' => "Username: @{$a->username} | Status: " . ucfirst($a->status),
                'url'         => route('superadmin.admins.show', $a->id),
                'icon'        => 'bi-shop-window',
                'color'       => 'danger',
                'time_ago'    => $a->created_at->diffForHumans(),
                'created_at'  => $a->created_at,
            ]);
        }

        $timeline = $timeline->sortByDesc('created_at')->values();

        // Top summary statistics
        $stats = [
            'total_users'     => User::count(),
            'total_admins'    => Admin::count(),
            'pending_orders'  => Order::where('payment_status', 'pending')->count(),
            'open_inquiries'  => Inquiry::where('status', 'open')->count(),
            'total_downloads' => Download::count(),
        ];

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'stats'    => $stats,
                'timeline' => $timeline,
            ]);
        }

        return view('superadmin.activities.index', compact(
            'recentUsers',
            'recentAdmins',
            'recentOrders',
            'recentProjects',
            'recentInquiries',
            'recentDownloads',
            'timeline',
            'stats'
        ));
    }
}
