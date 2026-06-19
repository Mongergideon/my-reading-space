<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class EnsureUserCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        if (!$request->cookie('user_id')) {
            $response->cookie('user_id', Str::uuid()->toString(), 60 * 24 * 365);
        }
        
        return $response;
    }
}
