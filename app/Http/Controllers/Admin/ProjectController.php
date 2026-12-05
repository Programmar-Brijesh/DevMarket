<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();
        $query = Project::where('admin_id', $adminId)->with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('technology', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $projects = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.projects.index', compact('projects', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'technology' => 'required|string|max:255',
            'project_type' => 'required|string|max:255',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'project_file' => 'nullable|file|mimes:zip,rar,7z,tar,pdf,txt|max:102400',
            'documentation' => 'nullable|file|mimes:pdf,docx,zip|max:20480',
            'demo_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'video_url' => 'nullable|url',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string',
            'tags' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'featured' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['featured'] = $request->has('featured');

        // Parse features array
        if (isset($validated['features'])) {
            $validated['features'] = array_values(array_filter($validated['features']));
        } else {
            $validated['features'] = [];
        }

        // Parse tags string into array
        if (!empty($validated['tags'])) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        } else {
            $validated['tags'] = [];
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        } else {
            $validated['thumbnail'] = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80';
        }

        // Handle gallery images upload
        $galleryImages = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryImages[] = $file->store('gallery', 'public');
            }
        }
        $validated['gallery_images'] = $galleryImages;

        // Handle protected project archive file (Private storage)
        if ($request->hasFile('project_file')) {
            $validated['project_file'] = $request->file('project_file')->store('projects', 'private');
        } else {
            $validated['project_file'] = 'projects/' . $validated['slug'] . '.zip';
        }

        // Handle documentation upload
        if ($request->hasFile('documentation')) {
            $validated['documentation'] = $request->file('documentation')->store('docs', 'public');
        }

        $validated['admin_id'] = auth('admin')->id();
        $validated['approval_status'] = 'pending';

        Project::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project submitted successfully! It is currently pending SuperAdmin approval before going live on the marketplace.');
    }

    public function show(Project $project)
    {
        if ($project->admin_id !== auth('admin')->id()) {
            abort(403, 'Unauthorized access to another seller project.');
        }

        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        if ($project->admin_id !== auth('admin')->id()) {
            abort(403, 'Unauthorized access to another seller project.');
        }

        $categories = Category::all();
        return view('admin.projects.edit', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project)
    {
        if ($project->admin_id !== auth('admin')->id()) {
            abort(403, 'Unauthorized access to another seller project.');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'technology' => 'required|string|max:255',
            'project_type' => 'required|string|max:255',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'project_file' => 'nullable|file|mimes:zip,rar,7z,tar,pdf,txt|max:102400',
            'documentation' => 'nullable|file|mimes:pdf,docx,zip|max:20480',
            'demo_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'video_url' => 'nullable|url',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string',
            'tags' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'featured' => 'nullable|boolean',
        ]);

        $validated['featured'] = $request->has('featured');

        if (isset($validated['features'])) {
            $validated['features'] = array_values(array_filter($validated['features']));
        }

        if (!empty($validated['tags'])) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        }

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('project_file')) {
            if ($project->project_file && Storage::disk('private')->exists($project->project_file)) {
                Storage::disk('private')->delete($project->project_file);
            }
            $validated['project_file'] = $request->file('project_file')->store('projects', 'private');
        }

        if ($request->hasFile('documentation')) {
            $validated['documentation'] = $request->file('documentation')->store('docs', 'public');
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Request $request, Project $project)
    {
        if ($project->admin_id !== auth('admin')->id()) {
            abort(403, 'Unauthorized access to another seller project.');
        }

        $project->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Project deleted successfully.']);
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}