<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if ($user['role'] !== 'admin' && ! in_array($user['role'], $roles)) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Cannot access with current role',
            ], 401);
        }

        return $next($request);
    }
}
