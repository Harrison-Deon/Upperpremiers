<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

class AIp
{
    protected array $allowed = [
    '192.168.100.9',          
    '102.220.12.54',
    '105.161.178.132',
    'fe80::ca9e:16ac:ea37:245f%21', 
    '192.168.43.87',                 
    'fe80::ca9e:16ac:ea37:245f%21',
    ' 172.25.128.1',
];

    public function handle(Request $request, Closure $next)
    {
        $clientIp = $this->getClientIp($request);

        if (!IpUtils::checkIp($clientIp, $this->allowed)) {
            // Mask as 404 instead of Forbidden
            abort(404, 'Not Found');
        }

        return $next($request);
    }

    protected function getClientIp(Request $request): string
    {
        $xff = $request->header('X-Forwarded-For');
        if ($xff) {
            $first = trim(explode(',', $xff)[0]);
            if (filter_var($first, FILTER_VALIDATE_IP)) {
                return $first;
            }
        }

        return $request->server('REMOTE_ADDR') ?? $request->ip();
    }
}
