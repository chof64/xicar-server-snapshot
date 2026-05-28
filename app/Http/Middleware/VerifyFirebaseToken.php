<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Auth;

class VerifyFirebaseToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $sessionToken = $request->cookie('firebase_token');

        if (!$sessionToken) {
            return response()->json([
                'error' => 'Missing_Cookie',
                'message' => 'Missing token cookie',
            ], 401);
        }

        try {
            $verified = FirebaseService::VerifyIdToken($sessionToken);
            // $request->attributes->set('user', $verified);
            $request->setUserResolver(fn () => $verified);
            // Auth::setUser($verified);

        } catch (\Kreait\Firebase\Exception\AuthException $e) {
            \Log::warning("Firebase Auth Failed: " . $e->getMessage());

            return response()->json([
                'error' => 'Invalid_Cookie',
                'message' => 'Invalid or Expired token cookie',
            ], 401);

        } catch (\Throwable $e) {
            throw $e;
        }

        return $next($request);
    }
}
