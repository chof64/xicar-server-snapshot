<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            auth('api')->authenticate();
        } catch (AuthenticationException) {
            return response()->json([
                'type'    => 'Unauthenticated',
                'message' => 'Invalid or missing token.',
            ], 401);
        }
        
        $user = auth('api')->user();
        if ($user->status === 'banned') {
            return response()->json([
                'type'    => 'Account_Banned',
                'message' => 'Your account has been permanently banned.',
            ], 403);
        }

        if (auth('api')->payload()->get('token_version') !== $user->token_version) {
            return response()->json([
                'type'    => 'Expired_Session',
                'message' => 'Your session has expired. Please login again.',
            ], 401);
        }
        return $next($request);
    }
}
