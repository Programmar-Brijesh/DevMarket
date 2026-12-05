<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;

class MailConfigService
{
    /**
     * Apply database SMTP settings dynamically to Laravel's runtime mail config.
     */
    public static function applyConfig(): void
    {
        try {
            $mailer     = Setting::get('mail_mailer', config('mail.default', 'smtp'));
            $host       = Setting::get('mail_host', config('mail.mailers.smtp.host'));
            $port       = Setting::get('mail_port', config('mail.mailers.smtp.port'));
            $username   = Setting::get('mail_username', config('mail.mailers.smtp.username'));
            $password   = Setting::get('mail_password', config('mail.mailers.smtp.password'));
            $encryption = Setting::get('mail_encryption', config('mail.mailers.smtp.scheme'));
            $fromAddr   = Setting::get('mail_from_address', config('mail.from.address'));
            $fromName   = Setting::get('mail_from_name', config('mail.from.name'));

            Config::set('mail.default', $mailer);
            if ($host) Config::set('mail.mailers.smtp.host', $host);
            if ($port) Config::set('mail.mailers.smtp.port', $port);
            if ($username) Config::set('mail.mailers.smtp.username', $username);
            if ($password) Config::set('mail.mailers.smtp.password', $password);
            
            if ($encryption === 'ssl') {
                Config::set('mail.mailers.smtp.scheme', 'smtps');
                Config::set('mail.mailers.smtp.encryption', 'ssl');
            } elseif ($encryption === 'tls') {
                Config::set('mail.mailers.smtp.scheme', null);
                Config::set('mail.mailers.smtp.encryption', 'tls');
            } else {
                Config::set('mail.mailers.smtp.scheme', $encryption);
            }

            if ($fromAddr) Config::set('mail.from.address', $fromAddr);
            if ($fromName) Config::set('mail.from.name', $fromName);
        } catch (\Throwable $e) {
            // Ignore database connection issues during early bootstrap
        }
    }
}
