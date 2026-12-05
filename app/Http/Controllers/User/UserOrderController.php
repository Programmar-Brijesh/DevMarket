<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class UserOrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orders = Order::with(['items.project.category'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('user.orders', compact('user', 'orders'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $order = Order::with(['items.project.category'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('user.orders_show', compact('user', 'order'));
    }
}
