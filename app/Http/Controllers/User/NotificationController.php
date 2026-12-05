<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of user notifications.
     */
    public function index()
    {
        $notifications = auth()->user()->appNotifications()
            ->latest()
            ->paginate(15);

        return view('user.notifications.index', compact('notifications'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = auth()->user()->appNotifications()->findOrFail($id);
        $notification->update(['read_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Notification marked as read.']);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read for the user.
     */
    public function markAllAsRead(Request $request)
    {
        auth()->user()->appNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'All notifications marked as read.']);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Clear all notifications for the user.
     */
    public function destroyAll(Request $request)
    {
        auth()->user()->appNotifications()->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'All notifications cleared.']);
        }

        return back()->with('success', 'All notifications cleared.');
    }
}
