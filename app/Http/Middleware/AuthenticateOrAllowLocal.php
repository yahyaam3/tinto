<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateOrAllowLocal
{
    public static function allows(Request $request): bool
    {
        return app()->environment('local')
            && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (self::allows($request)) {
            return $next($request);
        }

        return app(Authenticate::class)->handle($request, $next);
    }
}
