<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Redis;
use App\Jobs\FindDriverJob;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\RedisKeys\BookingKeys;
use App\RedisKeys\DriverKeys;
use App\RedisKeys\CustomerKeys;
use Illuminate\Support\Facades\Broadcast;
use App\Events\DriverMessageEvent;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\CustomerBookingResource;

class CustomerController extends Controller
{
    public function createBooking(BookingRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $customerID = $user['user_id'];

        try {
            return Cache::lock(CustomerKeys::getLockKey($customerID), 10)->block(3, function () use ($validated, $customerID) { 
                $existingBooking = Booking::where('customer_id', $customerID)
                    ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
                    ->first();

                if ($existingBooking) {
                    return response()->json([
                        'code' => 'Existing_Active_Booking',
                        'message' => 'Customer already has an active booking.',
                        'booking_id' => $existingBooking->id,
                    ], 409);
                }

                $bookingData = [
                    'customer_id' => $customerID,
                    'pickup_longitude' => $validated['pickup_longitude'],
                    'pickup_latitude' => $validated['pickup_latitude'],
                    'dropoff_longitude' => $validated['dropoff_longitude'],
                    'dropoff_latitude' => $validated['dropoff_latitude'],
                    'scheduled_at' => $validated['scheduled_at'] ?? null,
                    'fare' => $validated['fare'],
                ];

                $paymentData = [
                    'amount' => $validated['fare'],
                    'payment_method' => $validated['payment_method'],
                ];

                $booking = Booking::create($bookingData);
                $booking->payment()->create($paymentData);

                $pipeline = Redis::pipeline();

                $pipeline->hset(BookingKeys::getBookingKey($booking->id), [
                    "status" => "searching",
                    "retry_count" => 0,
                    "radius" => 1000,
                    "driver_queue" => json_encode([]),
                    "declined_drivers" => json_encode([]),
                    "current_driver" => '',
                ]);

                $pipeline->hset(CustomerKeys::getStateKey($customerID), [
                    'booking' => $booking->id,
                ]);

                $pipeline->exec();


                FindDriverJob::dispatch($booking);

                return response()->json([
                    'code' => 'Booking_Created',
                    'message' => 'The customer booking has been created successfully',
                    'booking_id' => $booking->id,
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function cancelBooking(Request $request)
    {
        $user = $request->user();
        $customerID = $user['user_id'];

        try {
            return Cache::lock(CustomerKeys::getLockKey($customerID), 10)->block(3, function () use ($customerID) { 
                $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

                if (empty($customerState) || empty($customerState['booking'])) {
                    return response()->json([
                        'code' => 'No_Active_Booking',
                        'message' => "Customer doesn't have active booking to close.",
                    ], 409);
                }

                $state = Redis::hgetall(BookingKeys::getBookingKey($customerState['booking']));
                $currentDriverID = $state['current_driver'] ?? null;
                if ($currentDriverID) {
                    try {
                        Cache::lock(DriverKeys::getLockKey($currentDriverID), 10)->block(3, function () use ($currentDriverID) {
                            $currentDriver = Redis::hgetall(DriverKeys::getStateKey($currentDriverID));
                            if (($currentDriver['status'] ?? null) === 'notified') {
                                Redis::hset(DriverKeys::getStateKey($currentDriverID), [
                                    'status' => 'available',
                                    'booking' => '',
                                ]);
                            }
                        });
                    } catch (LockTimeoutException $e) {
                        return response()->json([
                            'code' => 'Driver_State_Busy',
                            'message' => 'Driver state is currently being updated. Please try again.',
                        ], 409);
                    }
                }

                $existingBooking = Booking::find($customerState['booking']);
                $existingBooking->update([
                    'status' => 'cancelled',
                    'cancelled_by' => 'user',
                ]);
                $existingBooking->payment->update([
                    'status' => 'cancelled',
                ]);

                $pipeline = Redis::pipeline();
                $pipeline->del(BookingKeys::getBookingKey($customerState['booking']));
                $pipeline->del(CustomerKeys::getStateKey($customerID));
                $pipeline->exec();

                return response()->json([
                    'code' => 'Booking_Cancelled',
                    'message' => 'The customer booking has been cancelled successfully',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function cancelTrip(Request $request) 
    {
        $user = $request->user();
        $customerID = $user['user_id'];

        try {
            return Cache::lock(CustomerKeys::getLockKey($customerID), 10)->block(3, function () use ($customerID) { 
                $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

                if (empty($customerState) || empty($customerState['booking'])) {
                    return response()->json([
                        'code' => 'No_Active_Booking',
                        'message' => "Customer doesn't have active booking to close.",
                    ], 409);
                }

                $state = Redis::hgetall(BookingKeys::getBookingKey($customerState['booking']));
                $currentDriverID = $state['current_driver'] ?? null;
                if ($currentDriverID) {
                    try {
                        Cache::lock(DriverKeys::getLockKey($currentDriverID), 10)->block(3, function () use ($currentDriverID) {
                            $currentDriver = Redis::hgetall(DriverKeys::getStateKey($currentDriverID));
                            if (($currentDriver['status'] ?? null) === 'occupied') {
                                Redis::hset(DriverKeys::getStateKey($currentDriverID), [
                                    'status' => 'available',
                                    'booking' => '',
                                ]);
                            }
                        });
                    } catch (LockTimeoutException $e) {
                        return response()->json([
                            'code' => 'Driver_State_Busy',
                            'message' => 'Driver state is currently being updated. Please try again.',
                        ], 409);
                    }
                }
                
                $existingBooking = Booking::find($customerState['booking']);
                $existingBooking->update([
                    'status' => 'cancelled',
                    'cancelled_by' => 'user',
                ]);
                $existingBooking->payment->update([
                    'status' => 'cancelled',
                ]);

                $pipeline = Redis::pipeline();
                $pipeline->del(BookingKeys::getBookingKey($customerState['booking']));
                $pipeline->del(CustomerKeys::getStateKey($customerID));
                $pipeline->exec();

                // do penalties

                return response()->json([
                    'code' => 'Trip_Cancelled',
                    'message' => 'The customer trip has been cancelled successfully',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function getBookingHistory(Request $request) 
    {
        $user = $request->user();
        $customerID = $user['user_id'];

        $bookings = Booking::where('customer_id', $customerID)
            ->whereNotNull('driver_id')
            ->with('driver.driverProfile')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return CustomerBookingResource::collection($bookings);
    }

    public function sendMessage(SendMessageRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $customerID = $user['user_id'];

        $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

        if (empty($customerState) || empty($customerState['booking'])) {
            return response()->json([
                'code' => 'No_Active_Booking',
                'message' => "Cannot send message. Customer doesn't have active booking.",
            ], 409);
        }

        Broadcast::event(new DriverMessageEvent(
            $customerState['booking'],
            $validated['message'],
        ));
        
        return response()->json([
            'code' => 'Message_Sent',
            'message' => "The message was sent successfully.",
        ], 200);
    }
}
