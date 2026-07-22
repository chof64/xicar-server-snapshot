<?php

namespace App\Services;

use App\Models\DriverData\DriverService;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use App\Models\Auth\User;
use App\Models\DriverData\DriverProfile;
use App\Models\DriverData\Vehicle;

class DriverLogicService
{
    public function getLockKey(string $driverID): string
    {
        return "lock:driver:{$driverID}";
    }

    public function getGeoKey(string $geoType): string
    {
        return "driver:indexed:{$geoType}:geo";
    }

    public function getJsonStateKey(string $driverID): string
    {
        return "driver:state:{$driverID}";
    }

    public function withLock(string $driverID, Closure $callback): mixed
    {
        try {
            return Cache::lock($this->getLockKey($driverID), 10)->block(3, $callback);
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code'    => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function validateGoOnline(User $user, Vehicle $vehicle)
    {
        $this->assertDriverStatus($user->driverProfile);
        $this->assertDriverSuspension($vehicle->driverService);
        $this->assertVehicleOwnership($user, $vehicle);
        $this->assertVehicleStatus($vehicle);
    }

    protected function assertVehicleOwnership(User $user, Vehicle $vehicle)
    {
        if ($vehicle->driverService->driverProfile->user_id !== $user->id) {
            throw new ServiceException(409, 'Invalid_Vehicle_Owner');
        }
    }

    protected function assertVehicleStatus(Vehicle $vehicle)
    {
        if ($vehicle->status !== 'approved') {
            throw new ServiceException(403, 'Vehicle_Not_Approved');
        }
    }

    protected function assertDriverStatus(DriverProfile $driverProfile)
    {
        if (!$driverProfile->driverApplications->firstWhere('status', 'approved')) {
            throw new ServiceException(403, 'Driver_Not_Approved');
        }
    }

    protected function assertDriverSuspension(DriverService $driverService)
    {
        if ($driverService->suspended_until >= now()) {
            throw new ServiceException(403, 'Driver_Suspended');
        }
    }
}