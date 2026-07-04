<?php

namespace App\RedisKeys;

class BookingKeys
{
    public static function getLockKey(string $bookingID): string
    {
        return "lock:booking:{$bookingID}";
    }

    public static function getBookingKey(string $bookingID): string
    {
        return "booking_match:{$bookingID}";
    }
}
