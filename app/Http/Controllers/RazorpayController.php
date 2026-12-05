<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Mail\OrderReceiptMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayController extends Controller
{
    protected string $keyId;
    protected string $keySecret;
    protected string $currency;

    public function __construct()
    {
        $this->keyId = config('services.razorpay.key_id', env('RAZORPAY_KEY_ID', ''));
        $this->keySecret = config('services.razorpay.key_secret', env('RAZORPAY_KEY_SECRET', ''));
        $this->currency = config('services.razorpay.currency', 'INR');
    }

    /**
     * STEP 1: Backend - Create Order on Razorpay
     * Endpoint: POST /api/create-order or /checkout/razorpay/create-order
     */
    public function createOrder(Request $request)
    {
        if (empty($this->keyId) || empty($this->keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay credentials not configured.',
            ], 401);
        }

        $user = auth()->user();
        $project = null;

        // Fetch project by slug or project_id if provided
        if ($request->filled('slug')) {
            $project = Project::where('slug', $request->input('slug'))
                ->where('approval_status', 'approved')
                ->where('status', 'published')
                ->first();
        } elseif ($request->filled('project_id')) {
            $project = Project::where('id', $request->input('project_id'))
                ->where('approval_status', 'approved')
                ->where('status', 'published')
                ->first();
        }

        // Determine amount in paise (1 INR = 100 paise)
        if ($project) {
            $amountInPaise = (int) round($project->effective_price * 100);
        } elseif ($request->filled('amount')) {
            $amountInPaise = (int) $request->input('amount');
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Project or valid amount is required.',
            ], 400);
        }

        // Validate minimum amount (100 paise)
        if ($amountInPaise < 100) {
            return response()->json([
                'success' => false,
                'message' => 'Amount must be at least 100 paise (₹1.00).',
            ], 400);
        }

        $currency = $request->input('currency', $this->currency);
        $receipt = $request->input('receipt', 'RCPT-' . strtoupper(uniqid()));

        try {
            $api = new Api($this->keyId, $this->keySecret);
            $razorpayOrder = $api->order->create([
                'receipt'  => $receipt,
                'amount'   => $amountInPaise,
                'currency' => $currency,
                'notes'    => [
                    'user_id'       => $user?->id,
                    'user_email'    => $user?->email,
                    'project_id'    => $project?->id,
                    'project_title' => $project?->title,
                ],
            ]);

            return response()->json([
                'success'   => true,
                'order_id'  => $razorpayOrder['id'],
                'id'        => $razorpayOrder['id'],
                'amount'    => $razorpayOrder['amount'],
                'currency'  => $razorpayOrder['currency'],
                'receipt'   => $razorpayOrder['receipt'],
                'key_id'    => $this->keyId,
                'project'   => $project ? [
                    'id'              => $project->id,
                    'title'           => $project->title,
                    'slug'            => $project->slug,
                    'effective_price' => $project->effective_price,
                ] : null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Razorpay Order Creation Error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create Razorpay order: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * STEP 3: Backend - Verify Payment Signature
     * Endpoint: POST /api/verify-payment or /checkout/razorpay/verify
     * Algorithm: HMAC-SHA256(order_id + "|" + payment_id, KEY_SECRET)
     */
    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
            'project_id'          => 'nullable|integer',
            'slug'                => 'nullable|string',
            'buyer_note'          => 'nullable|string|max:1000',
        ]);

        $paymentId = $validated['razorpay_payment_id'];
        $orderId = $validated['razorpay_order_id'];
        $signature = $validated['razorpay_signature'];

        if (empty($this->keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay secret key not configured on server.',
            ], 500);
        }

        // Calculate expected HMAC SHA256 signature: order_id + "|" + payment_id
        $payload = $orderId . '|' . $paymentId;
        $expectedSignature = hash_hmac('sha256', $payload, $this->keySecret);

        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Razorpay Signature Mismatch', [
                'expected' => $expectedSignature,
                'received' => $signature,
                'order_id' => $orderId,
                'payment_id' => $paymentId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid payment signature. Payment could not be verified.',
            ], 400);
        }

        // Signature is authentic and verified!
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User must be authenticated to complete purchase.',
            ], 401);
        }

        // Find the project being purchased
        $project = null;
        if (!empty($validated['slug'])) {
            $project = Project::where('slug', $validated['slug'])->first();
        } elseif (!empty($validated['project_id'])) {
            $project = Project::where('id', $validated['project_id'])->first();
        }

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found for this order.',
            ], 404);
        }

        // Prevent duplicate order creation if user already paid with this payment ID
        $existingOrder = Order::where('transaction_id', $paymentId)
            ->where('payment_status', 'paid')
            ->first();

        if ($existingOrder) {
            $item = $existingOrder->items()->where('project_id', $project->id)->first();
            return response()->json([
                'success'      => true,
                'message'      => 'Payment already processed and verified!',
                'order_id'     => $existingOrder->id,
                'redirect_url' => route('orders.success', $existingOrder->id),
                'download_url' => $item ? route('download.file', $item->id) : route('downloads'),
            ]);
        }

        // Create completed order with instant paid status
        $order = Order::create([
            'order_number'       => 'ORD-' . strtoupper(uniqid()),
            'user_id'            => $user->id,
            'total_amount'       => $project->effective_price,
            'status'             => 'completed',
            'payment_status'     => 'paid',
            'payment_method'     => 'razorpay',
            'transaction_id'     => $paymentId,
            'payment_app'        => 'Razorpay Checkout',
            'buyer_note'         => $validated['buyer_note'] ?? 'Paid securely via Razorpay',
            'verified_at'        => now(),
        ]);

        $orderItem = OrderItem::create([
            'order_id'   => $order->id,
            'project_id' => $project->id,
            'price'      => $project->effective_price,
        ]);

        // Send AppNotification to Buyer
        AppNotification::sendToUser(
            $user->id,
            'Payment Successful - Order #' . $order->order_number,
            'Your payment of $' . number_format($project->effective_price, 2) . ' for "' . $project->title . '" was successful via Razorpay. Your project download is now unlocked!',
            'success',
            route('orders.success', $order->id)
        );

        // Send AppNotification to Seller if project has seller admin
        if ($project->admin_id) {
            AppNotification::sendToAdmin(
                $project->admin_id,
                'New Sale Completed #' . $order->order_number,
                'Buyer ' . $user->name . ' purchased project "' . $project->title . '" for $' . number_format($project->effective_price, 2) . ' via Razorpay.',
                'success',
                route('admin.orders.show', $order->id)
            );
        }

        // Send email receipt
        try {
            Mail::to($user->email)->send(new OrderReceiptMail($order));
        } catch (\Throwable $e) {
            Log::info('Order receipt email error: ' . $e->getMessage());
        }

        return response()->json([
            'success'      => true,
            'message'      => 'Payment verified successfully! Your download is now available.',
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
            'redirect_url' => route('orders.success', $order->id),
            'download_url' => route('download.file', $orderItem->id),
        ]);
    }
}
