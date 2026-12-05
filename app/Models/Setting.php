<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Cache key prefix for individual platform settings.
     */
    protected const CACHE_PREFIX = 'platform_setting_';

    /**
     * Helper to get a setting value with a fallback default and caching.
     */
    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever(self::CACHE_PREFIX . $key, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return ($setting && $setting->value !== null && $setting->value !== '') ? $setting->value : $default;
        });
    }

    /**
     * Helper to set a setting value and invalidate cache.
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_PREFIX . $key);
    }

    /**
     * Helper to delete/forget a setting and clear cache.
     */
    public static function forget(string $key): void
    {
        static::where('key', $key)->delete();
        Cache::forget(self::CACHE_PREFIX . $key);
    }

    /**
     * Clear all platform setting caches.
     */
    public static function clearCache(): void
    {
        try {
            Cache::flush();
        } catch (\Throwable $e) {
            // Ignore
        }
    }

    /**
     * Helper to safely remove an uploaded branding asset from storage and reset setting.
     */
    public static function deleteAsset(string $key): void
    {
        $path = static::get($key);
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        static::set($key, null);
    }

    /**
     * Get the single source of truth for the platform site name.
     */
    public static function siteName(): string
    {
        return static::get('site_name', 'DevMarket');
    }

    /**
     * Get the browser / meta title for the platform.
     */
    public static function siteTitle(): string
    {
        $name = static::siteName();
        return static::get('site_title', $name . ' | Premium Digital Assets');
    }

    /**
     * Get the resolved URL for brand logos with robust fallbacks.
     * Types: 'main', 'dark', 'login'
     */
    public static function logoUrl(string $type = 'main'): string
    {
        $path = null;

        if ($type === 'dark') {
            $path = static::get('site_dark_logo') ?: static::get('site_logo');
        } elseif ($type === 'login') {
            $path = static::get('login_logo') ?: static::get('site_logo');
        } else {
            $path = static::get('site_logo');
        }

        if (!empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        // Default / Fallback branding asset located in public/
        return asset('DevMarketPlaceLogo.png');
    }

    public static function mainLogoUrl(): string
    {
        return static::logoUrl('main');
    }

    public static function darkLogoUrl(): string
    {
        return static::logoUrl('dark');
    }

    /**
     * Convenient alias for login logo URL.
     */
    public static function loginLogoUrl(): string
    {
        return static::logoUrl('login');
    }

    /**
     * Get the resolved URL for the website favicon with fallback.
     */
    public static function faviconUrl(): string
    {
        $path = static::get('site_favicon');

        if (!empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        // Default favicon located in public/
        return asset('favicon.ico');
    }
}
