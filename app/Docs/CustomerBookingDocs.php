<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Customer Bookings", description: "Endpoints for customer ride bookings, messaging, reporting, and rating")]
class CustomerBookingDocs
{
    #[OA\Get(
        path: "/customer/bookings",
        summary: "Get customer booking history",
        description: "Retrieves paginated historical bookings for the authenticated customer",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Paginated booking history list",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "array",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "id", type: "integer", example: 101),
                                    new OA\Property(property: "driver_name", type: "string", example: "Juan Cruz"),
                                    new OA\Property(property: "driver_number", type: "string", example: "09123456789"),
                                    new OA\Property(property: "fare", type: "number", format: "float", example: 150.00),
                                    new OA\Property(property: "pickup_latitude", type: "number", format: "float", example: 14.5995),
                                    new OA\Property(property: "pickup_longitude", type: "number", format: "float", example: 120.9842),
                                    new OA\Property(property: "pickup_place_id", type: "string", nullable: true, example: "ChIJb8W4k..."),
                                    new OA\Property(property: "dropoff_latitude", type: "number", format: "float", example: 14.6100),
                                    new OA\Property(property: "dropoff_longitude", type: "number", format: "float", example: 121.0123),
                                    new OA\Property(property: "dropoff_place_id", type: "string", nullable: true, example: "ChIJc8X5l..."),
                                    new OA\Property(property: "status", type: "string", example: "completed", description: "pending | searching | in_progress | completed | cancelled"),
                                    new OA\Property(property: "service_type", type: "string", example: "four-wheels")
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function getBookingHistory() {}

    #[OA\Get(
        path: "/customer/bookings/{bookingID}",
        summary: "Get customer booking details",
        description: "Retrieves full details, driver information, payment status, and rating data for a specific customer booking",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 101)
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Full booking details returned",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "id", type: "integer", example: 101),
                                new OA\Property(property: "pickup_latitude", type: "number", format: "float", example: 14.5995),
                                new OA\Property(property: "pickup_longitude", type: "number", format: "float", example: 120.9842),
                                new OA\Property(property: "pickup_place_id", type: "string", nullable: true, example: "ChIJb8W4k..."),
                                new OA\Property(property: "dropoff_latitude", type: "number", format: "float", example: 14.6100),
                                new OA\Property(property: "dropoff_longitude", type: "number", format: "float", example: 121.0123),
                                new OA\Property(property: "dropoff_place_id", type: "string", nullable: true, example: "ChIJc8X5l..."),
                                new OA\Property(property: "service_type", type: "string", example: "four-wheels"),
                                new OA\Property(property: "fare", type: "number", format: "float", example: 150.00),
                                new OA\Property(property: "status", type: "string", example: "completed"),
                                new OA\Property(property: "cancelled_by", type: "string", nullable: true, example: null),
                                new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2026-07-28T10:00:00.000000Z"),
                                new OA\Property(property: "completed_at", type: "string", format: "date-time", nullable: true, example: "2026-07-28T10:25:00.000000Z"),
                                new OA\Property(
                                    property: "rating_data",
                                    type: "object",
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: "rating", type: "number", format: "float", example: 5.0),
                                        new OA\Property(property: "review", type: "string", nullable: true, example: "Great ride!"),
                                        new OA\Property(property: "is_default", type: "boolean", example: false)
                                    ]
                                ),
                                new OA\Property(
                                    property: "driver_data",
                                    type: "object",
                                    nullable: true,
                                    properties: [
                                        new OA\Property(property: "name", type: "string", example: "Juan Cruz"),
                                        new OA\Property(property: "profile_picture_link", type: "string", example: "https://example.com/storage/photo.jpg")
                                    ]
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Booking not found")
        ]
    )]
    public function getBookingDetails() {}


    #[OA\Post(
        path: "/customer/bookings/create-booking",
        summary: "Create ride booking",
        description: "Creates a new ride booking and initiates driver search job",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["pickup_longitude", "pickup_latitude", "dropoff_longitude", "dropoff_latitude", "service_type", "payment_method"],
                properties: [
                    new OA\Property(property: "pickup_longitude", type: "number", format: "float", example: 120.9842),
                    new OA\Property(property: "pickup_latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "dropoff_longitude", type: "number", format: "float", example: 121.0123),
                    new OA\Property(property: "dropoff_latitude", type: "number", format: "float", example: 14.6100),
                    new OA\Property(property: "service_type", type: "string", enum: ["four-wheels", "two-wheels"], example: "four-wheels"),
                    new OA\Property(property: "payment_method", type: "string", enum: ["cash", "wallet", "gcash"], example: "cash"),
                    new OA\Property(property: "scheduled_at", type: "string", format: "date-time", nullable: true),
                    new OA\Property(property: "additional_information", type: "string", nullable: true, description: "Optional notes, landmark details, or pickup instructions for the driver", example: "Please wait near Gate 2 lobby entrance.")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking created successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Created"),
                        new OA\Property(property: "message", type: "string", example: "The customer booking has been created successfully"),
                        new OA\Property(property: "booking_id", type: "integer", example: 101)
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Customer already has an active booking"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function createBooking() {}

    #[OA\Post(
        path: "/customer/bookings/cancel-booking",
        summary: "Cancel pending booking",
        description: "Cancels a pending or searching booking request before trip starts",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking cancelled successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Cancelled"),
                        new OA\Property(property: "message", type: "string", example: "The customer booking has been cancelled successfully")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "No active booking to cancel or invalid state")
        ]
    )]
    public function cancelBooking() {}

    #[OA\Post(
        path: "/customer/bookings/cancel-trip",
        summary: "Cancel ongoing trip",
        description: "Cancels an ongoing trip when driver is on the way",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip cancelled successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Cancelled"),
                        new OA\Property(property: "message", type: "string", example: "The customer booking has been cancelled successfully")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "No active trip to cancel or invalid state")
        ]
    )]
    public function cancelTrip() {}

    #[OA\Post(
        path: "/customer/bookings/send-message",
        summary: "Send in-app chat message to driver",
        description: "Broadcasts a chat message from customer to driver during active trip",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["message"],
                properties: [
                    new OA\Property(property: "message", type: "string", example: "I am waiting near the main entrance.")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Message sent",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Message_Sent"),
                        new OA\Property(property: "message", type: "string", example: "The message was sent successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "No active booking")
        ]
    )]
    public function sendMessage() {}

    #[OA\Post(
        path: "/customer/bookings/submit-report",
        summary: "Submit report for a booking",
        description: "Submits an incident or complaint report for a specific booking",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["report_type", "description"],
                properties: [
                    new OA\Property(property: "report_type", type: "string", example: "unsafe_driving"),
                    new OA\Property(property: "description", type: "string", example: "Driver was speeding.")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Report submitted",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Report_Submitted"),
                        new OA\Property(property: "message", type: "string", example: "The booking report was submitted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Booking not found"),
            new OA\Response(response: 409, description: "Report already exists")
        ]
    )]
    public function submitBookingReport() {}

    #[OA\Post(
        path: "/customer/bookings/{bookingID}/submit-rating",
        summary: "Submit rating for a completed trip",
        description: "Rates driver and provides review for a completed booking",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "b123")
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["rating"],
                properties: [
                    new OA\Property(property: "rating", type: "number", format: "float", example: 5.0),
                    new OA\Property(property: "review", type: "string", example: "Great driver, very smooth ride!")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Rating submitted",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Rating_Submitted"),
                        new OA\Property(property: "message", type: "string", example: "The booking rating was submitted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Completed booking or rating record not found"),
            new OA\Response(response: 409, description: "Rating window expired")
        ]
    )]
    public function submitBookingRating() {}
}
