<?php

namespace App\Http\Middleware;

use App\Models\GeneralLanding;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $general = GeneralLanding::first();

        // Maintenance ON → TAMPILKAN VIEW LANGSUNG
        if (
            $general?->maintenance_mode &&
            !$request->is('admin/*')
        ) {
            return response()
                ->view('landing.maintenance', [], 503);
        }
        return $next($request);
    }
}
