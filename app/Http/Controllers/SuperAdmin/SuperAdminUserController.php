<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount(['orders', 'downloads']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('superadmin.users.index', compact('users'));
    }

    public function destroy(Request $request, User $user)
    {
        $user->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Customer account deleted successfully.']);
        }

        return redirect()->route('superadmin.users.index')
            ->with('success', 'Customer account deleted successfully.');
    }

    /**
     * Instantly block/suspend or unblock a buyer/user account.
     */
    public function toggleBlock(User $user)
    {
        $newStatus = ($user->status === 'suspended') ? 'active' : 'suspended';
        $user->update(['status' => $newStatus]);

        $actionText = ($newStatus === 'suspended') ? 'blocked/suspended' : 'reactivated';

        return back()->with('success', "Customer account {$user->name} has been {$actionText}.");
    }
}
