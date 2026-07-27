<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Authentication", description: "Endpoints for phone OTP authentication and JWT token management")]
class AuthDocs
{
    #[OA\Post(
        path: "/auth/otp/send",
        summary: "Request OTP code",
        description: "Sends an OTP code via M360 SMS service to the given mobile number",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["phone_number"],
                properties: [
                    new OA\Property(property: "phone_number", type: "string", example: "09123456789", description: "Philippine mobile number starting with 09 (11 digits)")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "OTP sent successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "OTP_Sent"),
                        new OA\Property(property: "message", type: "string", example: "The otp was sent successfully.")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error"),
            new OA\Response(response: 500, description: "System error")
        ]
    )]
    public function requestOTP() {}

    #[OA\Post(
        path: "/auth/otp/verify",
        summary: "Verify OTP code and authenticate",
        description: "Verifies the 6-digit OTP code and returns a JWT bearer token",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["phone_number", "otp"],
                properties: [
                    new OA\Property(property: "phone_number", type: "string", example: "09123456789"),
                    new OA\Property(property: "otp", type: "string", example: "123456")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "OTP accepted and JWT token issued",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "OTP_Accepted"),
                        new OA\Property(property: "message", type: "string", example: "The otp was correct and accepted"),
                        new OA\Property(property: "token", type: "string", example: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...")
                    ]
                )
            ),
            new OA\Response(response: 403, description: "Account banned"),
            new OA\Response(response: 422, description: "Invalid or expired OTP")
        ]
    )]
    public function verifyOTP() {}

    #[OA\Post(
        path: "/auth/logout",
        summary: "Logout user",
        description: "Invalidates the active JWT authentication token",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Successfully logged out",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "Logged_Out"),
                        new OA\Property(property: "message", type: "string", example: "Successfully logged out.")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function logout() {}

    #[OA\Get(
        path: "/auth/refresh",
        summary: "Refresh JWT token",
        description: "Refreshes and returns a new JWT authentication token",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Token refreshed successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "Token_Refreshed"),
                        new OA\Property(property: "token", type: "string", example: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function refresh() {}
}
