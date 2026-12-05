<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class SuperAdminDownloadController extends Controller
{
    public function index(Request $request)
    {
        $query = Download::with(['user', 'orderItem.project']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('orderItem', function ($q) use ($search) {
                $q->where('project_title', 'like', "%{$search}%");
            })->orWhere('ip_address', 'like', "%{$search}%");
        }

        $downloads = $query->latest('downloaded_at')->paginate(12)->withQueryString();

        return view('superadmin.downloads.index', compact('downloads'));
    }
}
