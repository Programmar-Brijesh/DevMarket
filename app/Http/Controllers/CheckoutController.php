<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->where('approval_status', 'approved')
            ->where('status', 'published')
            ->with('admin')
            ->firstOrFail();
        return view('checkout.index', compact('project'));
    }

    public function process(Request $request, $slug)
    {
        $project = Project::where('slug', $slug)
            ->where('approval_status', 'approved')
            ->where('status', 'published')
            ->firstOrFail();
        $user = auth()->user();

        $validated = $request->validate([
            'transaction_id'     => 'required|string|max:255',
            'payment_app'        => 'required|string|max:100',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'buyer_note'         => 'nullable|string|max:1000',
        ]);

        $screenshotPath = $request->file('payment_screenshot')->store('payment_screenshots', 'public');

        // Create Order in Pending Payment Status awaiting Seller Verification
        $order = Order::create([
            'order_number'       => 'ORD-' . strtoupper(uniqid()),
            'user_id'            => $user->id,
            'total_amount'       => $project->effective_price,
            'status'             => 'pending',
            'payment_status'     => 'pending',
            'payment_method'     => 'upi',
            'transaction_id'     => $validated['transaction_id'],
            'payment_screenshot' => $screenshotPath,
            'payment_app'        => $validated['payment_app'],
            'buyer_note'         => $validated['buyer_note'] ?? null,
        ]);

        $orderItem = OrderItem::create([
            'order_id'   => $order->id,
            'project_id' => $project->id,
            'price'      => $project->effective_price,
        ]);

        // Send AppNotification to Buyer
        \App\Models\AppNotification::sendToUser(
            $user->id,
            'Payment Proof Submitted - Order #' . $order->order_number,
            'Your payment of $' . number_format($project->effective_price, 2) . ' for "' . $project->title . '" has been submitted for seller verification.',
            'info',
            route('orders.success', $order->id)
        );

        // Send AppNotification to Seller if project has seller admin
        if ($project->admin_id) {
            \App\Models\AppNotification::sendToAdmin(
                $project->admin_id,
                'New Payment Verification Request #' . $order->order_number,
                'Buyer ' . $user->name . ' submitted UTR: ' . $validated['transaction_id'] . ' for project "' . $project->title . '". Please verify and approve.',
                'warning',
                route('admin.orders.show', $order->id)
            );
        }

        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OrderReceiptMail($order));
        } catch (\Throwable $e) {}

        return redirect()->route('orders.success', $order->id)
            ->with('success', 'Payment proof submitted successfully! Your order is currently awaiting seller verification.');
    }

    public function success($id)
    {
        $order = Order::with(['items.project'])->where('user_id', auth()->id())->findOrFail($id);
        return view('checkout.success', compact('order'));
    }
}
