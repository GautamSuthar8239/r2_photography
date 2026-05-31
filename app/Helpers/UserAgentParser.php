<?php

namespace App\Helpers;

class UserAgentParser
{
    public static function parse(?string $ua): array
    {
        if (!$ua) {
            return [
                'browser' => 'Unknown',
                'browser_version' => null,
                'os' => 'Unknown',
                'os_version' => null,
                'device_type' => 'desktop',
            ];
        }

        $browser = 'Unknown';
        $browserVersion = null;
        $os = 'Unknown';
        $osVersion = null;
        $deviceType = 'desktop';

        if (preg_match('/Edge\/([\d.]+)/', $ua, $m)) {
            $browser = 'Edge';
            $browserVersion = $m[1];
        } elseif (preg_match('/Edg\/([\d.]+)/', $ua, $m)) {
            $browser = 'Edge';
            $browserVersion = $m[1];
        } elseif (preg_match('/OPR\/([\d.]+)/', $ua, $m)) {
            $browser = 'Opera';
            $browserVersion = $m[1];
        } elseif (preg_match('/Opera\/([\d.]+)/', $ua, $m)) {
            $browser = 'Opera';
            $browserVersion = $m[1];
        } elseif (preg_match('/Firefox\/([\d.]+)/', $ua, $m)) {
            $browser = 'Firefox';
            $browserVersion = $m[1];
        } elseif (preg_match('/Chrome\/([\d.]+)/', $ua, $m)) {
            $browser = 'Chrome';
            $browserVersion = $m[1];
        } elseif (preg_match('/Safari\/([\d.]+)/', $ua, $m)) {
            $browser = 'Safari';
            $browserVersion = $m[1];
        }

        if (preg_match('/Windows NT ([\d.]+)/', $ua, $m)) {
            $os = 'Windows';
            $osVersion = self::windowsVersion($m[1]);
        } elseif (preg_match('/Mac OS X ([\d_]+)/', $ua, $m)) {
            $os = 'macOS';
            $osVersion = str_replace('_', '.', $m[1]);
        } elseif (preg_match('/Android ([\d.]+)/', $ua, $m)) {
            $os = 'Android';
            $osVersion = $m[1];
        } elseif (preg_match('/iPhone OS ([\d_]+)/', $ua, $m)) {
            $os = 'iOS';
            $osVersion = str_replace('_', '.', $m[1]);
        } elseif (preg_match('/iPad.*OS ([\d_]+)/', $ua, $m)) {
            $os = 'iOS';
            $osVersion = str_replace('_', '.', $m[1]);
        } elseif (preg_match('/Linux/', $ua)) {
            $os = 'Linux';
        }

        if (preg_match('/iPhone|Android.*Mobile|Mobile.*Android|webOS|BlackBerry|IEMobile|Opera Mini/i', $ua)) {
            $deviceType = 'mobile';
        } elseif (preg_match('/iPad|Tablet|Android(?!.*Mobile)/i', $ua)) {
            $deviceType = 'tablet';
        }

        return [
            'browser' => $browser,
            'browser_version' => $browserVersion,
            'os' => $os,
            'os_version' => $osVersion,
            'device_type' => $deviceType,
        ];
    }

    public static function formatDevice(?string $ua): string
    {
        $info = self::parse($ua);
        $icons = ['mobile' => '📱', 'tablet' => '📟', 'desktop' => '💻'];

        return ($icons[$info['device_type']] ?? '💻') . ' ' . $info['browser'] . ' · ' . $info['os'];
    }

    public static function formatReferrer(?string $referrer): string
    {
        if (!$referrer) {
            return '-';
        }

        $host = parse_url($referrer, PHP_URL_HOST);
        $host = $host ?: $referrer;

        $names = [
            'google.' => 'Google',
            'facebook.' => 'Facebook',
            'instagram.' => 'Instagram',
            'twitter.' => 'Twitter / X',
            'x.' => 'Twitter / X',
            'linkedin.' => 'LinkedIn',
            'youtube.' => 'YouTube',
            'pinterest.' => 'Pinterest',
            'whatsapp.' => 'WhatsApp',
            'telegram.' => 'Telegram',
            'reddit.' => 'Reddit',
            'tumblr.' => 'Tumblr',
            'bing.' => 'Bing',
            'yahoo.' => 'Yahoo',
            'duckduckgo.' => 'DuckDuckGo',
            'baidu.' => 'Baidu',
            'yandex.' => 'Yandex',
        ];

        $label = $host;
        foreach ($names as $domain => $name) {
            if (str_contains($host, $domain)) {
                $label = $name;
                break;
            }
        }

        return $label . ' — ' . $referrer;
    }

    private static function windowsVersion(string $version): string
    {
        return match ($version) {
            '10.0' => '10/11',
            '6.3' => '8.1',
            '6.2' => '8',
            '6.1' => '7',
            '6.0' => 'Vista',
            '5.2' => 'XP x64',
            '5.1' => 'XP',
            default => $version,
        };
    }
}
