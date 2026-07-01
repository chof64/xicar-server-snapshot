<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\FirebaseService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Kreait\Firebase\Exception\AuthException;
use Symfony\Component\HttpFoundation\Response;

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

            $request->setUserResolver(fn() => $user);

            // Suspension enforcement check
            $dbUser = User::find($verified['user_id']);
            if ($dbUser && $dbUser->status === 'suspended') {
                $isAppealRequest = $request->is('api/driver/appeal');

                if ($isAppealRequest) {
                    // Allow appeal request to proceed
                } elseif ($dbUser->suspended_until && now()->greaterThan(\Carbon\Carbon::parse($dbUser->suspended_until))) {
                    // Auto-unsuspend since time has expired
                    $dbUser->update([
                        'status' => 'active',
                        'suspended_until' => null,
                    ]);
                } else {
                    return response()->json([
                        'error' => 'Account_Suspended',
                        'message' => 'Your account has been suspended.',
                        'suspension_reason' => $dbUser->suspension_reason,
                        'suspended_until' => $dbUser->suspended_until ? \Carbon\Carbon::parse($dbUser->suspended_until)->toIso8601String() : null,
                    ], 403);
                }
            }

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
