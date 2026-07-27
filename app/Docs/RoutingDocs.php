<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Customer Routing", description: "Endpoints for calculating ride routes, fare estimates, and ETAs")]
class RoutingDocs
{
    #[OA\Post(
        path: "/customer/route-estimates",
        summary: "Get route and fare estimates",
        description: "Calculates route distance, duration, geometry, and estimated fare for car and motorcycle services",
        tags: ["Customer Routing"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["pickup_latitude", "pickup_longitude", "destination_latitude", "destination_longitude"],
                properties: [
                    new OA\Property(property: "pickup_latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "pickup_longitude", type: "number", format: "float", example: 120.9842),
                    new OA\Property(property: "destination_latitude", type: "number", format: "float", example: 14.6100),
                    new OA\Property(property: "destination_longitude", type: "number", format: "float", example: 121.0123)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Route estimates calculated successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "pickup", type: "array", items: new OA\Items(type: "number", format: "float")),
                        new OA\Property(property: "destination", type: "array", items: new OA\Items(type: "number", format: "float")),
                        new OA\Property(property: "options", type: "array", items: new OA\Items(type: "object"))
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Unable to calculate routing directions")
        ]
    )]
    public function getEstimates() {}

    #[OA\Post(
        path: "/customer/route-eta",
        summary: "Calculate route ETA",
        description: "Calculates distance and duration between start and end points for a given profile (motorcycle or driving_car)",
        tags: ["Customer Routing"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["start_latitude", "start_longitude", "end_latitude", "end_longitude", "profile"],
                properties: [
                    new OA\Property(property: "start_latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "start_longitude", type: "number", format: "float", example: 120.9842),
                    new OA\Property(property: "end_latitude", type: "number", format: "float", example: 14.6100),
                    new OA\Property(property: "end_longitude", type: "number", format: "float", example: 121.0123),
                    new OA\Property(property: "profile", type: "string", enum: ["motorcycle", "driving_car"], example: "motorcycle")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "ETA calculated",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "distance_meters", type: "number", format: "float", example: 4500.5),
                        new OA\Property(property: "duration_seconds", type: "number", format: "float", example: 540.25)
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Unable to calculate directions"),
            new OA\Response(response: 500, description: "Routing service unavailable")
        ]
    )]
    public function calculateEta() {}
}
