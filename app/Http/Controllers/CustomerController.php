<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BookingRequest;
use App\Services\BookingService;
use App\Models\Booking;
use App\Events\BookingNotification;

class CustomerController extends Controller
{
    public function createBooking(BookingRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();

        $validated['user_id'] = $user['user_id'];

        $booking = Booking::create($validated);

        BookingService::dispatchBooking($booking);

        return response()->json([
            'code' => 'Booking_Created',
            'message' => `The customer booking has been created successfuly`,
        ], 200);
    }

    public function sendMessage()
    {
        broadcast(new BookingNotification(1, 2))->toOthers();

        return response()->json([
            'message' => "Message sent (Maybe)",
        ]);
    }
}
