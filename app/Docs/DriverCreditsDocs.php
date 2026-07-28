<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Credits", description: "Endpoints for driver credit wallet balance, earnings statistics, and ledger transaction history")]
class DriverCreditsDocs
{
    #[OA\Get(
        path: "/customer/credits",
        summary: "Get driver credit dashboard & earnings",
        description: "Retrieves the driver's current wallet credit balance and earnings statistics categorized by today, weekly, and monthly completed trips",
        tags: ["Driver Credits"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver credit dashboard data returned",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "balance", type: "number", format: "float", example: 500.00, description: "Current wallet credit balance"),
                        new OA\Property(
                            property: "earnings",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "today",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "amount", type: "number", format: "float", example: 1250.00),
                                        new OA\Property(property: "completed_trips", type: "integer", example: 8)
                                    ]
                                ),
                                new OA\Property(
                                    property: "weekly",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "amount", type: "number", format: "float", example: 7500.00),
                                        new OA\Property(property: "completed_trips", type: "integer", example: 45)
                                    ]
                                ),
                                new OA\Property(
                                    property: "monthly",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "amount", type: "number", format: "float", example: 28000.00),
                                        new OA\Property(property: "completed_trips", type: "integer", example: 180)
                                    ]
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function dashboard() {}

    #[OA\Get(
        path: "/customer/credits/transaction-history",
        summary: "Get credit transaction history",
        description: "Retrieves paginated ledger transaction history showing credit, debit, running balance, transaction type, and timestamp",
        tags: ["Driver Credits"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Paginated list of credit ledger transactions",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "array",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "transaction_type", type: "string", example: "commission_fee", description: "top_up | commission_fee | refund | adjustment"),
                                    new OA\Property(property: "debit", type: "number", format: "float", example: 20.00),
                                    new OA\Property(property: "credit", type: "number", format: "float", example: 0.00),
                                    new OA\Property(property: "running_balance", type: "number", format: "float", example: 480.00),
                                    new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2026-07-28T14:30:00.000000Z")
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function transactionHistory() {}
}
