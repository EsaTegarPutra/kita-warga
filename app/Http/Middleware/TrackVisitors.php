<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('counted')) {
            Visitor::firstOrCreate([
                'ip_address' => $request->ip(),
                'visit_date' => now()->toDateString()
            ]);
            $request->session()->put('counted', true);
        }

        return $next($request);
    }
}
