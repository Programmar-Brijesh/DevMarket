<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Project;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    /**
     * Display a public seller profile with all their approved projects.
     */
    public function show(int $sellerId)
    {
        $seller = Admin::where('status', 'active')->findOrFail($sellerId);

        $projects = Project::where('admin_id', $seller->id)
            ->where('approval_status', 'approved')
            ->where('status', 'published')
            ->with('category')
            ->latest()
            ->paginate(9);

        return view('marketplace.seller', compact('seller', 'projects'));
    }
}
