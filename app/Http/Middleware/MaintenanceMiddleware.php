<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Settings\GeneralSettings;

class MaintenanceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settings = app(GeneralSettings::class);

        if (!$settings->MaintenanceMode) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && ($user['role'] ?? null) === 'admin') {
            return $next($request);
        }

        return response()->json([
            'code'    => 'Maintenance',
            'message' => 'The server is currently under maintenance. Please try again later.',
        ], 503);
    }
}
