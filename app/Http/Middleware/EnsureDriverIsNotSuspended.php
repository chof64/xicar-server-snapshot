<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDriverIsNotSuspended
{
    /**
     * Handle an incoming request.
     *
     * Only applied to operational driver routes (go-online, bookings, etc.).
     * Profile/data routes are NOT covered by this middleware so suspended
     * drivers can still read their own data, check their suspension status,
     * and submit appeals.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $dbUser = User::with('driverProfile')->find($user['user_id']);

        if (!$dbUser || !$dbUser->driverProfile) {
            return $next($request);
        }

        $profile = $dbUser->driverProfile;

        // No active suspension — let the request through
        if (!$profile->suspended_until) {
            return $next($request);
        }

        // Suspension has expired — auto-clear and let through
        if (now()->greaterThan(\Carbon\Carbon::parse($profile->suspended_until))) {
            $profile->update([
                'suspended_until' => null,
                'suspension_reason' => null,
            ]);

            return $next($request);
        }

        // Active suspension — block this operational request
        return response()->json([
            'error' => 'Account_Suspended',
            'message' => 'Your account is suspended. You cannot perform this action.',
            'suspension_reason' => $profile->suspension_reason,
            'suspended_until' => \Carbon\Carbon::parse($profile->suspended_until)->toIso8601String(),
        ], 403);
    }
}
