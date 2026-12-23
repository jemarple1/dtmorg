<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsurePracticeVisitorCookie
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $visitor = $request->cookie('practice_visitor');

        if (! is_string($visitor) || $visitor === '') {
            $visitor = (string) Str::uuid();
            $request->attributes->set('practice_visitor', $visitor);
        }

        $response = $next($request);

        if (! $request->cookie('practice_visitor')) {
            $response->headers->setCookie(cookie('practice_visitor', $visitor, 60 * 24 * 365));
        }

        return $response;
    }
}
