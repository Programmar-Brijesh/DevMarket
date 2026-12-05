<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminManagementController extends Controller
{
    /**
     * Display a listing of regular admin accounts.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'all');

        $query = Admin::latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($tab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($tab === 'active') {
            $query->where('status', 'active');
        } elseif ($tab === 'suspended') {
            $query->where('status', 'suspended');
        }

        $admins = $query->paginate(10)->withQueryString();

        $pendingCount   = Admin::where('status', 'pending')->count();
        $activeCount    = Admin::where('status', 'active')->count();
        $suspendedCount = Admin::where('status', 'suspended')->count();

        return view('superadmin.admins.index', compact('admins', 'tab', 'pendingCount', 'activeCount', 'suspendedCount'));
    }

    /**
     * Display Admin details and all projects uploaded by this admin.
     */
    public function show(Admin $admin)
    {
        $projects = $admin->projects()->with('category')->latest()->paginate(10);
        return view('superadmin.admins.show', compact('admin', 'projects'));
    }

    /**
     * Approve a pending seller account.
     */
    public function approve(Admin $admin)
    {
        $admin->update(['status' => 'active']);

        try {
            Mail::raw(
                "Hi {$admin->name},\n\nGreat news! Your seller account on ProjectHub has been approved.\n\nYou can now log in and start uploading your projects:\n" . url('/admin/login') . "\n\nWelcome aboard!\n\nThe ProjectHub Team",
                function ($message) use ($admin) {
                    $message->to($admin->email)
                            ->subject('Your Seller Account Has Been Approved – ProjectHub');
                }
            );
        } catch (\Throwable $e) {
            logger()->error('Seller approval email failed: ' . $e->getMessage());
        }

        return back()->with('success', "Seller account for {$admin->name} has been approved.");
    }

    /**
     * Reject / suspend a seller account.
     */
    public function reject(Admin $admin)
    {
        $admin->update(['status' => 'suspended']);

        try {
            Mail::raw(
                "Hi {$admin->name},\n\nUnfortunately, your seller application on ProjectHub could not be approved at this time.\n\nIf you believe this is an error, please contact our support team.\n\nThe ProjectHub Team",
                function ($message) use ($admin) {
                    $message->to($admin->email)
                            ->subject('Your Seller Application Status – ProjectHub');
                }
            );
        } catch (\Throwable $e) {
            logger()->error('Seller rejection email failed: ' . $e->getMessage());
        }

        return back()->with('warning', "Seller account for {$admin->name} has been rejected.");
    }

    /**
     * Instantly block/suspend or unblock a seller/admin account.
     */
    public function toggleBlock(Admin $admin)
    {
        $newStatus = ($admin->status === 'suspended') ? 'active' : 'suspended';
        $admin->update(['status' => $newStatus]);

        // If suspended, draft all projects owned by this seller
        if ($newStatus === 'suspended') {
            $admin->projects()->update(['status' => 'draft']);
        }

        $actionText = ($newStatus === 'suspended') ? 'blocked/suspended' : 'reactivated';

        return back()->with('success', "Seller account {$admin->name} has been {$actionText}.");
    }

    /**
     * Store a newly created Admin in storage (SuperAdmin-created = auto active).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username',
            'email'    => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:8',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status']   = 'active'; // SuperAdmin-created admins are instantly active

        Admin::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin account created successfully!']);
        }

        return redirect()->route('superadmin.admins.index')
            ->with('success', 'Admin account created successfully!');
    }

    /**
     * Update the specified Admin in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email'    => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:8',
            'status'   => 'nullable|in:pending,active,suspended',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin account updated successfully!']);
        }

        return redirect()->route('superadmin.admins.index')
            ->with('success', 'Admin account updated successfully!');
    }

    /**
     * Remove the specified Admin from storage.
     */
    public function destroy(Request $request, Admin $admin)
    {
        $admin->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin account revoked and deleted successfully!']);
        }

        return redirect()->route('superadmin.admins.index')
            ->with('success', 'Admin account revoked and deleted successfully!');
    }
}
