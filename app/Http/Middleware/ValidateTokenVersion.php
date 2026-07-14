<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateTokenVersion
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tokenVersion = auth('api')->payload()->get('token_version');
        
        if ($tokenVersion !== auth('api')->user()->token_version) {
            return response()->json([
                'type' => 'Expired_Session',
                'message' => 'Your session has expired. Please login again',
            ], 401);
        }

        return $next($request);
    }
}
