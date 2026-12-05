<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of registered users.
     */
    public function index(Request $request)
    {
        $query = User::withCount(['orders', 'wishlists'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display the specified user details.
     */
    public function show(User $user)
    {
        $user->load(['orders.items.project', 'wishlists.project']);

        $totalSpent = $user->orders()->where('payment_status', 'paid')->sum('total_amount');

        return view('admin.users.show', compact('user', 'totalSpent'));
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user)
    {
        if ($user->orders()->count() > 0) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Cannot delete user with existing orders.'], 422);
            }
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot delete user with existing orders.');
        }

        $user->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'User deleted successfully.']);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
