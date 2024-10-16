<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $all = $request->all();
        if (($request->routeIs("orders.download_labels") || $request->routeIs("orders.download_return_labels"))) {
            Log::info("Download label route");
            Log::info(print_r($request->header("Authorization"), true));
        }

        return $next($request);
    }
}