<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureServiceAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $service): Response
    {
        $user = auth('api')->user();
        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }
        if (!in_array($service, $user->getAccessibleServices())) {
            return response()->json([
                'type'    => 'Service_Not_Enrolled',
                'message' => "You are not enrolled in the {$service} service.",
            ], 403);
        }
        return $next($request);
    }
}
