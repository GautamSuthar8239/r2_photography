<?php

namespace App\Http\Middleware;

use App\Helpers\UserAgentParser;
use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && !$request->ajax() && !$request->is('admin/*')) {
            $ua = $request->userAgent();
            $parsed = UserAgentParser::parse($ua);

            $record = PageView::where('ip', $request->ip())
                ->where('url', $request->path())
                ->whereDate('visited_at', today())
                ->first();

            if ($record) {
                $record->increment('visits');
                $record->update(['visited_at' => now()]);
            } else {
                PageView::create([
                    'ip' => $request->ip(),
                    'user_agent' => $ua,
                    'browser' => $parsed['browser'],
                    'browser_version' => $parsed['browser_version'],
                    'os' => $parsed['os'],
                    'os_version' => $parsed['os_version'],
                    'device_type' => $parsed['device_type'],
                    'url' => $request->path(),
                    'full_url' => $request->fullUrl(),
                    'referrer' => $request->header('referer'),
                    'user_name' => null,
                    'visited_at' => now(),
                ]);
            }
        }

        return $next($request);
    }
}
