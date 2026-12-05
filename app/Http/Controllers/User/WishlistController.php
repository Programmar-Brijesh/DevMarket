<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $wishlists = Wishlist::with('project.category')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(9);

        return view('user.wishlist', compact('user', 'wishlists'));
    }

    public function toggle(Request $request, Project $project)
    {
        $user = auth()->user();

        $existing = Wishlist::where('user_id', $user->id)
            ->where('project_id', $project->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Project removed from your wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
            ]);
            $status = 'added';
            $message = 'Project added to your wishlist!';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
