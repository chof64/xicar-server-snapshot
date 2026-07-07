<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDriverIsActive
{
    /**
     * Block suspended drivers from performing booking-related actions.
     *
     * Suspended drivers can still access read-only data (profile, history,
     * suspension-status, appeal) — only ride-action routes are gated here.
     *
     * Also auto-clears an expired suspension so the driver is unblocked
     * the moment the suspension duration lapses.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $dbUser = User::with('driverProfile')->find($user['user_id']);

        if (!$dbUser || !$dbUser->driverProfile) {
            return $next($request);
        }

        $profile = $dbUser->driverProfile;
        $suspendedUntil = $profile->suspended_until;

        if (!$suspendedUntil) {
            return $next($request);
        }

        $suspendedUntilDate = \Carbon\Carbon::parse($suspendedUntil);

        // Auto-clear expired suspension
        if (now()->greaterThan($suspendedUntilDate)) {
            $profile->update([
                'suspended_until' => null,
                'suspension_reason' => null,
            ]);

            return $next($request);
        }

        // Active suspension — block the action
        return response()->json([
            'error' => 'Account_Suspended',
            'message' => 'Your account is suspended. You cannot perform this action.',
            'suspension_reason' => $profile->suspension_reason,
            'suspended_until' => $suspendedUntilDate->toIso8601String(),
        ], 403);
    }
}
