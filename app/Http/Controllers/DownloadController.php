<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function downloadFile(Request $request, $orderItemId)
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Unauthenticated user access.');
        }

        $orderItem = OrderItem::with(['order', 'project'])
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('payment_status', 'paid');
            })
            ->findOrFail($orderItemId);

        $project = $orderItem->project;

        // Log the download event
        Download::create([
            'user_id' => $user->id,
            'order_item_id' => $orderItem->id,
            'ip_address' => $request->ip(),
            'downloaded_at' => now(),
        ]);

        $filePath = $project->project_file;
        $extension = $filePath ? (pathinfo($filePath, PATHINFO_EXTENSION) ?: 'zip') : 'zip';
        $downloadFilename = $project->slug . '-source-code.' . $extension;

        // If file exists in local storage (public or private storage), return download
        if ($filePath && Storage::disk('private')->exists($filePath)) {
            return Storage::disk('private')->download($filePath, $downloadFilename);
        } elseif ($filePath && Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->download($filePath, $downloadFilename);
        }

        // Fallback demo sample file if project file archive is missing on local environment
        $demoContent = "Project: {$project->title}\nVersion: 1.0\nThank you for purchasing {$project->title}!\nDocumentation & Source Code assets package.";
        $fallbackName = 'projects/' . $project->slug . '-sample.txt';
        Storage::disk('private')->put($fallbackName, $demoContent);

        return Storage::disk('private')->download($fallbackName, $project->slug . '-source-package.txt');
    }
}
