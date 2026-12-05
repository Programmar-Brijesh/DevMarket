<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Project;
use Illuminate\Http\Request;

class SuperAdminProjectController extends Controller
{
    /**
     * Display a listing of all uploaded projects for SuperAdmin review.
     */
    public function index(Request $request)
    {
        $query = Project::with(['admin', 'category'])->latest();

        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->input('approval_status'));
        }

        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->input('admin_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('technology', 'like', "%{$search}%");
            });
        }

        $projects = $query->paginate(12)->withQueryString();
        $admins = Admin::all();

        return view('superadmin.projects.index', compact('projects', 'admins'));
    }

    /**
     * Approve a project submission for the public marketplace.
     */
    public function approve(Project $project)
    {
        $project->update([
            'approval_status' => 'approved',
            'status' => 'published',
        ]);

        return redirect()->back()->with('success', 'Project "' . $project->title . '" has been approved and published to the public marketplace.');
    }

    /**
     * Reject a project submission.
     */
    public function reject(Project $project)
    {
        $project->update([
            'approval_status' => 'rejected',
            'status' => 'draft',
        ]);

        return redirect()->back()->with('success', 'Project "' . $project->title . '" submission was rejected.');
    }

    /**
     * Toggle project visibility status between published and draft.
     */
    public function toggleStatus(Project $project)
    {
        $newStatus = $project->status === 'published' ? 'draft' : 'published';
        $project->update(['status' => $newStatus]);

        return redirect()->back()->with('success', 'Project visibility status updated to ' . ucfirst($newStatus) . '.');
    }

    /**
     * Delete a project.
     */
    public function destroy(Request $request, Project $project)
    {
        $project->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Project deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Project deleted successfully.');
    }
}
