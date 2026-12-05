<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('category')
            ->where('approval_status', 'approved')
            ->where('status', 'published');

        // Search title/description/technology/tags
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('technology', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->input('category'));
            });
        }

        // Technology filter
        if ($request->filled('tech')) {
            $query->where('technology', 'like', "%{$request->input('tech')}%");
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float)$request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float)$request->input('max_price'));
        }

        // Sort options
        switch ($request->input('sort')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'featured':
                $query->orderBy('featured', 'desc')->latest();
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $projects = $query->paginate(9)->withQueryString();
        $categories = Category::withCount(['projects' => function ($q) {
            $q->where('approval_status', 'approved')->where('status', 'published');
        }])->get();

        $technologies = ['Laravel', 'Flutter', 'Python', 'Java', 'Bootstrap', 'React', 'Android'];

        return view('marketplace.index', compact('projects', 'categories', 'technologies'));
    }

    public function show($slug)
    {
        $project = Project::with(['category', 'admin'])
            ->where('slug', $slug)
            ->where('approval_status', 'approved')
            ->where('status', 'published')
            ->firstOrFail();

        $hasPurchased = false;
        if (auth('web')->check()) {
            $hasPurchased = auth('web')->user()->orders()
                ->where('payment_status', 'paid')
                ->whereHas('items', function ($q) use ($project) {
                    $q->where('project_id', $project->id);
                })->exists();
        }

        $relatedProjects = Project::where('category_id', $project->category_id)
            ->where('id', '!=', $project->id)
            ->where('approval_status', 'approved')
            ->where('status', 'published')
            ->take(3)
            ->get();

        return view('marketplace.show', compact('project', 'relatedProjects', 'hasPurchased'));
    }
}
