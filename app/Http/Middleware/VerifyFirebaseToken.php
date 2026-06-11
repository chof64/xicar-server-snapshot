<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Auth;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Kreait\Firebase\Exception\AuthException;
use App\Models\User;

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

            $user = Cache::remember($verified['user_id'], now()->addMinutes(20), function () use ($verified) {
                $user = User::find($verified['user_id']);

                if (!$user) {
                    $user = FirebaseService::createdExistingUser($verified['user_id']);
                    // $user = User::create([
                    //     'user_id' => $verified['user_id'],
                    // ]);
                }

                return [
                    'user_id' => $verified['user_id'],
                    'email' => $verified['email'],
                    'role' => $user['role'],
                ];
            });

            $request->setUserResolver(fn () => $user);

        } catch (FailedToVerifyToken $e) {
            return response()->json([
                'error' => 'Invalid_Cookie',
                'message' => 'Invalid or Expired token cookie',
            ], 401);
        } catch (AuthException $e) {
            \Log::error("Auth System Error: {$e}");
            return response()->json([
                'error' => 'Auth_Error',
                'message' => 'Auth system error',
            ], 500);
        } catch (\Exception $e) {
            \Log::error("Main System Error: {$e}");
            return response()->json([
                'error' => 'System_Error',
                'message' => 'Main system error',
            ], 500);
        }

        return $next($request);
    }
}
