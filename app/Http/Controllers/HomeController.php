<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Download;
use App\Models\Project;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Display the dynamic marketplace home page.
     */
    public function index()
    {
        $featuredProjects = Project::with('category')
            ->where('approval_status', 'approved')
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount(['projects' => function ($q) {
            $q->where('approval_status', 'approved')->where('status', 'published');
        }])->get();

        $totalProjectsCount = Project::where('approval_status', 'approved')->where('status', 'published')->count();
        $totalDownloadsCount = Download::count();
        $totalCustomersCount = User::count();
        $totalTechStacksCount = Category::count();

        $heroProject = $featuredProjects->first();

        return view('home', compact(
            'featuredProjects',
            'categories',
            'totalProjectsCount',
            'totalDownloadsCount',
            'totalCustomersCount',
            'totalTechStacksCount',
            'heroProject'
        ));
    }
}
