<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Mail\TestSmtpMail;
use App\Models\Setting;
use App\Services\MailConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailSettingController extends Controller
{
    /**
     * Display SuperAdmin SMTP Mail Settings.
     */
    public function index()
    {
        $mailConfig = [
            'mail_mailer'       => Setting::get('mail_mailer', config('mail.default', 'smtp')),
            'mail_host'         => Setting::get('mail_host', config('mail.mailers.smtp.host', 'smtp.mailtrap.io')),
            'mail_port'         => Setting::get('mail_port', config('mail.mailers.smtp.port', '587')),
            'mail_username'     => Setting::get('mail_username', config('mail.mailers.smtp.username', '')),
            'mail_password'     => Setting::get('mail_password', config('mail.mailers.smtp.password', '')),
            'mail_encryption'   => Setting::get('mail_encryption', config('mail.mailers.smtp.scheme', 'tls')),
            'mail_from_address' => Setting::get('mail_from_address', config('mail.from.address', 'noreply@projecthub.com')),
            'mail_from_name'    => Setting::get('mail_from_name', config('mail.from.name', 'ProjectHub Marketplace')),
        ];

        return view('superadmin.settings.mail', compact('mailConfig'));
    }

    /**
     * Update SuperAdmin SMTP Mail Credentials in database.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'mail_mailer'       => 'required|string',
            'mail_host'         => 'required|string',
            'mail_port'         => 'required|numeric',
            'mail_username'     => 'nullable|string',
            'mail_password'     => 'nullable|string',
            'mail_encryption'   => 'required|string',
            'mail_from_address' => 'required|email',
            'mail_from_name'    => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        // Apply updated config immediately to current runtime session
        MailConfigService::applyConfig();

        return redirect()->route('superadmin.mail-settings.index')
            ->with('success', 'SMTP Email credentials updated and applied successfully!');
    }

    /**
     * Send a Test Verification Email using the current SMTP credentials.
     */
    public function sendTestMail(Request $request)
    {
        $request->validate([
            'recipient_email' => 'required|email',
        ]);

        MailConfigService::applyConfig();

        try {
            Mail::to($request->input('recipient_email'))->send(new TestSmtpMail());

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Test email sent successfully to ' . $request->input('recipient_email')]);
            }

            return redirect()->route('superadmin.mail-settings.index')
                ->with('success', 'Test email sent successfully to ' . $request->input('recipient_email') . '!');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Failed to send test email: ' . $e->getMessage()], 422);
            }

            return redirect()->route('superadmin.mail-settings.index')
                ->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }
}
