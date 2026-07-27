<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Operations", description: "Endpoints for driver online/offline status and location tracking")]
#[OA\Tag(name: "Driver Bookings", description: "Endpoints for driver booking management and trip flow")]
class DriverOperationDocs
{
    #[OA\Post(
        path: "/driver/go-online",
        summary: "Set driver online",
        description: "Sets driver to online state and registers current vehicle & location in Redis GEO index",
        tags: ["Driver Operations"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["vehicle_id", "latitude", "longitude"],
                properties: [
                    new OA\Property(property: "vehicle_id", type: "integer", example: 1),
                    new OA\Property(property: "latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "longitude", type: "number", format: "float", example: 120.9842)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver online state updated",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Driver_Online"),
                        new OA\Property(property: "message", type: "string", example: "The driver is now online. Ready to receive bookings")
                    ]
                )
            ),
            new OA\Response(response: 403, description: "Insufficient balance"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function goOnline() {}

    #[OA\Post(
        path: "/driver/go-offline",
        summary: "Set driver offline",
        description: "Removes driver from Redis online GEO tracking and clears available state",
        tags: ["Driver Operations"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver offline state set",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Driver_Offline"),
                        new OA\Property(property: "message", type: "string", example: "The driver is now offline.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Driver already offline or busy")
        ]
    )]
    public function goOffline() {}

    #[OA\Post(
        path: "/driver/update-location",
        summary: "Update driver GPS location",
        description: "Updates driver's real-time latitude/longitude in Redis GEO index",
        tags: ["Driver Operations"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["latitude", "longitude"],
                properties: [
                    new OA\Property(property: "latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "longitude", type: "number", format: "float", example: 120.9842)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Location updated successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Location_Updated"),
                        new OA\Property(property: "message", type: "string", example: "Driver location updated successfully.")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function updateLocation() {}

    #[OA\Post(
        path: "/driver/bookings/{bookingID}/accept",
        summary: "Accept booking offer",
        description: "Accepts an offered booking and sets trip status to in_progress",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "b123")
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking accepted",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Accepted"),
                        new OA\Property(property: "message", type: "string", example: "The booking has been accepted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Invalid booking state"),
            new OA\Response(response: 409, description: "Invalid driver state")
        ]
    )]
    public function acceptBooking() {}

    #[OA\Post(
        path: "/driver/bookings/{bookingID}/decline",
        summary: "Decline booking offer",
        description: "Declines an offered booking, passing it to the next available driver",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "b123")
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking declined",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Declined"),
                        new OA\Property(property: "message", type: "string", example: "The booking has been declined successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function declineBooking() {}

    #[OA\Post(
        path: "/driver/bookings/start-trip",
        summary: "Start trip",
        description: "Marks trip as started once driver picks up the customer",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip started successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Trip_Started"),
                        new OA\Property(property: "message", type: "string", example: "The trip has been started.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function startTrip() {}

    #[OA\Post(
        path: "/driver/bookings/cancel-trip",
        summary: "Cancel active trip by driver",
        description: "Cancels an ongoing trip with cancellation reason",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["cancellation_reason"],
                properties: [
                    new OA\Property(property: "cancellation_reason", type: "string", example: "Vehicle emergency breakdown")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip cancelled",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Trip_Cancelled"),
                        new OA\Property(property: "message", type: "string", example: "The trip has been cancelled.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function cancelTrip() {}

    #[OA\Post(
        path: "/driver/bookings/end-trip",
        summary: "End trip",
        description: "Completes trip, calculates commission, and updates driver credit balance",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip ended successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Trip_Ended"),
                        new OA\Property(property: "message", type: "string", example: "The trip has been ended.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function endTrip() {}

    #[OA\Get(
        path: "/driver/bookings",
        summary: "Get driver booking history",
        description: "Retrieves paginated historical bookings completed/handled by the driver",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Paginated list of driver bookings")
        ]
    )]
    public function getBookingHistory() {}

    #[OA\Post(
        path: "/driver/bookings/send-message",
        summary: "Send in-app chat message to customer",
        description: "Broadcasts a message from driver to customer during active trip",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["message"],
                properties: [
                    new OA\Property(property: "message", type: "string", example: "I have arrived at your pickup spot.")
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
            new OA\Response(response: 409, description: "Invalid driver status")
        ]
    )]
    public function sendMessage() {}

    #[OA\Post(
        path: "/driver/bookings/arrived",
        summary: "Notify customer of driver arrival",
        description: "Broadcasts an arrival notification event to the customer",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Customer notified",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Customer_Notified"),
                        new OA\Property(property: "message", type: "string", example: "The customer was notified successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver status")
        ]
    )]
    public function arrived() {}
}
