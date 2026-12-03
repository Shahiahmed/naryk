<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    private const FBROKER_MOBILE_URL = 'https://freedombank.onelink.me/WNLd/hxnt72vu';
    private const FBROKER_DESKTOP_URL = 'https://fbroker.onelink.me/hVb3/xbim64wz';

    public function fbroker(Request $request): RedirectResponse
    {
        $targetUrl = $this->isMobile($request)
            ? self::FBROKER_MOBILE_URL
            : self::FBROKER_DESKTOP_URL;

        return redirect()
            ->away($targetUrl, 302)
            ->withHeaders([
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
                'Vary' => 'User-Agent, Sec-CH-UA-Mobile',
            ]);
    }

    private function isMobile(Request $request): bool
    {
        if ($request->header('Sec-CH-UA-Mobile') === '?1') {
            return true;
        }

        $userAgent = (string) $request->userAgent();

        if ($userAgent === '') {
            return false;
        }

        return preg_match(
            '/(android|iphone|ipod|ipad|webos|blackberry|iemobile|opera mini|opera mobi|mobile|tablet|silk|kindle|windows phone|harmonyos|miui|ucbrowser|samsungbrowser)/i',
            $userAgent
        ) === 1;
    }
}
