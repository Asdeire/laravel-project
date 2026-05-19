<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class EnsureKitchenIsOpen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $now = Carbon::now();
        
        // Let's assume kitchen hours are between 8:00 and 23:00
        if ($now->hour < 8 || $now->hour >= 23) {
            abort(403, 'The kitchen is currently closed.');
        }

        return $next($request);
    }
}
