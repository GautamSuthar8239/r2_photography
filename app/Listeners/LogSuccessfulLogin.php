<?php

namespace App\Listeners;

use App\Helpers\UserAgentParser;
use App\Models\LoginLog;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        try {
            $exists = LoginLog::where('user_id', $event->user->id)
                ->where('login_at', '>=', now()->subSeconds(5))
                ->exists();

            if ($exists) {
                return;
            }

            $ua = request()->userAgent();
            $parsed = UserAgentParser::parse($ua);

            LoginLog::create([
                'user_id' => $event->user->id,
                'ip_address' => request()->ip(),
                'user_agent' => $ua,
                'browser' => $parsed['browser'],
                'browser_version' => $parsed['browser_version'],
                'os' => $parsed['os'],
                'os_version' => $parsed['os_version'],
                'device_type' => $parsed['device_type'],
                'login_at' => now(),
            ]);
        } catch (\Throwable $e) {
            logger()->error('LoginLog failed: ' . $e->getMessage());
        }
    }
}
