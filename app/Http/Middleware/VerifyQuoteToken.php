<?php

namespace App\Http\Middleware;

use App\Models\Quote;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyQuoteToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return response()->json(parse_url(request()->headers->get('referer'), PHP_URL_HOST), 401);

        if($request->getHost() == env("SANCTUM_STATEFUL_DOMAINS"))
        {
            return $next($request);
        }

        $token = $request->query('token');

        if (!$token || !Quote::where('token', $token)->exists()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}