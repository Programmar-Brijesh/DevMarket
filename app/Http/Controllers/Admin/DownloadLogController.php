<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadLogController extends Controller
{
    /**
     * Display a listing of seller project download logs.
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        $query = Download::whereHas('orderItem.project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->with(['user', 'orderItem.project'])->latest('downloaded_at');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('orderItem.project', function ($pq) use ($search) {
                      $pq->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $downloads = $query->paginate(20)->withQueryString();
        $totalDownloadsCount = Download::whereHas('orderItem.project', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->count();

        return view('admin.downloads.index', compact('downloads', 'totalDownloadsCount'));
    }
}
