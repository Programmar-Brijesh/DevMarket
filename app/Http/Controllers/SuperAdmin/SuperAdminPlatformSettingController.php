<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuperAdminPlatformSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name'          => Setting::get('site_name', 'DevMarket'),
            'site_title'         => Setting::get('site_title', Setting::siteName() . ' | Premium Digital Assets'),
            'site_email'         => Setting::get('site_email', 'support@projecthub.com'),
            'currency_symbol'    => Setting::get('currency_symbol', '$'),
            'currency_code'      => Setting::get('currency_code', 'USD'),
            'commission_rate'    => Setting::get('commission_rate', '10'),
            'maintenance_mode'   => Setting::get('maintenance_mode', '0'),
            
            // Custom asset storage paths (if set)
            'site_logo'          => Setting::get('site_logo'),
            'site_dark_logo'     => Setting::get('site_dark_logo'),
            'site_favicon'       => Setting::get('site_favicon'),
            'login_logo'         => Setting::get('login_logo'),

            // Resolved URLs with reliable default fallbacks
            'site_logo_url'      => Setting::logoUrl('main'),
            'site_dark_logo_url' => Setting::logoUrl('dark'),
            'site_favicon_url'   => Setting::faviconUrl(),
            'login_logo_url'     => Setting::logoUrl('login'),
        ];

        return view('superadmin.settings.platform', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name'        => 'required|string|max:255',
            'site_title'       => 'nullable|string|max:255',
            'site_email'       => 'required|email|max:255',
            'currency_symbol'  => 'required|string|max:10',
            'currency_code'    => 'required|string|max:10',
            'commission_rate'  => 'required|numeric|min:0|max:100',
            'maintenance_mode' => 'nullable|in:0,1',
            'site_logo'        => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'site_dark_logo'   => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'site_favicon'     => 'nullable|mimes:ico,png,jpg,jpeg,svg|max:2048',
            'login_logo'       => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
        ]);

        // 1. Save general text & platform settings
        Setting::set('site_name', trim($validated['site_name']));
        Setting::set('site_title', trim($validated['site_title'] ?? ''));
        Setting::set('site_email', trim($validated['site_email']));
        Setting::set('currency_symbol', trim($validated['currency_symbol']));
        Setting::set('currency_code', strtoupper(trim($validated['currency_code'])));
        Setting::set('commission_rate', (string)$validated['commission_rate']);
        Setting::set('maintenance_mode', $request->has('maintenance_mode') ? '1' : '0');

        // 2. Handle brand asset uploads & removals
        $this->handleAssetUpload($request, 'site_logo', 'site_logo');
        $this->handleAssetUpload($request, 'site_dark_logo', 'site_dark_logo');
        $this->handleAssetUpload($request, 'site_favicon', 'site_favicon');
        $this->handleAssetUpload($request, 'login_logo', 'login_logo');

        return redirect()->route('superadmin.settings.platform')
            ->with('success', 'Platform settings & site branding updated successfully!');
    }

    /**
     * Securely handle brand asset uploads, replacement, and resets.
     */
    private function handleAssetUpload(Request $request, string $field, string $settingKey): void
    {
        // Check for removal/reset request
        if ($request->boolean('remove_' . $settingKey)) {
            $currentPath = Setting::get($settingKey);
            if ($currentPath && Storage::disk('public')->exists($currentPath)) {
                Storage::disk('public')->delete($currentPath);
            }
            Setting::forget($settingKey);
            return;
        }

        // Check for new uploaded file
        if ($request->hasFile($field) && $request->file($field)->isValid()) {
            $file = $request->file($field);

            // Delete existing custom uploaded asset from storage disk (never delete default logo in public folder)
            $oldPath = Setting::get($settingKey);
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            // Generate safe unique filename
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $safeName = $settingKey . '_' . time() . '_' . uniqid() . '.' . strtolower($extension);
            $storedPath = $file->storeAs('branding', $safeName, 'public');

            Setting::set($settingKey, $storedPath);
        }
    }
}
