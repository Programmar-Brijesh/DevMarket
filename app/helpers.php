<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Helper to retrieve or set platform settings.
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    function setting(?string $key = null, $default = null)
    {
        if (is_null($key)) {
            return app(Setting::class);
        }

        return Setting::get($key, $default);
    }
}
