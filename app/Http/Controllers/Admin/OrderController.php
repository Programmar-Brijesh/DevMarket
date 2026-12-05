<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        $query = Order::whereHas('items.project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->with(['user', 'items.project'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('payment_status', $request->input('status'));
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $adminId = auth('admin')->id();

        // Ensure order contains seller's project
        $hasSellerProject = $order->items()->whereHas('project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->exists();

        if (!$hasSellerProject) {
            abort(403, 'Unauthorized access to customer order.');
        }

        $order->load(['user', 'items.project.category']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Approve customer payment and unlock download access.
     */
    public function approve(Request $request, Order $order)
    {
        $adminId = auth('admin')->id();

        $hasSellerProject = $order->items()->whereHas('project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->exists();

        if (!$hasSellerProject) {
            abort(403, 'Unauthorized access to customer order.');
        }

        $order->update([
            'payment_status' => 'paid',
            'status'         => 'completed',
            'verified_at'    => now(),
        ]);

        \App\Models\AppNotification::sendToUser(
            $order->user_id,
            'Payment Verified! Order #' . $order->order_number,
            'Your payment has been verified by the seller. Project downloads are now unlocked!',
            'success',
            route('downloads')
        );

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Payment verified successfully! Download access has been granted to the buyer.');
    }

    /**
     * Reject customer payment submission.
     */
    public function reject(Request $request, Order $order)
    {
        $adminId = auth('admin')->id();

        $hasSellerProject = $order->items()->whereHas('project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->exists();

        if (!$hasSellerProject) {
            abort(403, 'Unauthorized access to customer order.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $order->update([
            'payment_status'   => 'rejected',
            'status'           => 'cancelled',
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        \App\Models\AppNotification::sendToUser(
            $order->user_id,
            'Payment Verification Issue: Order #' . $order->order_number,
            'Your payment proof was not approved. Reason: ' . $request->input('rejection_reason'),
            'danger',
            route('user.orders.show', $order->id)
        );

        return redirect()->route('admin.orders.show', $order->id)
            ->with('warning', 'Payment proof rejected. Notification sent to the buyer.');
    }
}
