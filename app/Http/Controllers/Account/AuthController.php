<?php

namespace App\Http\Controllers\Account;

use Illuminate\Http\Request;
use App\Services\M360;
use App\Models\Auth\User;
use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Authentication", description: "Endpoints for phone OTP authentication and JWT token management")]
class AuthController extends Controller
{
    public function __construct(
        private M360 $m360,
    ) {}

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
            new OA\Response(
                response: 422,
                description: "Validation error"
            ),
            new OA\Response(
                response: 500,
                description: "System error"
            )
        ]
    )]
    public function requestOTP(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'regex:/^09\d{9}$/'],
        ]);

        try {
            $this->m360->sendOTP($validated['phone_number'], 'auth');
        } catch (\Exception $e) {
            \Log::error('AuthController Error: ' . $e);
            return response()->json([
                'type' => 'System_Error',
                'message' => "Main system error",
            ], 500);
        }

        return response()->json([
            'type' => 'OTP_Sent',
            'message' => "The otp was sent successfully.",
        ], 200);
    }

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
            new OA\Response(
                response: 403,
                description: "Account banned"
            ),
            new OA\Response(
                response: 422,
                description: "Invalid or expired OTP"
            )
        ]
    )]
    public function verifyOTP(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'regex:/^09\d{9}$/'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $success = $this->m360->verifyOTP($validated['phone_number'], $validated['otp'], 'auth');

        if (!$success) {
            return response()->json([
                'type' => 'OTP_Error',
                'message' => 'The otp for the given number is incorrect or has expired',
            ], 422);
        }

        $user = User::firstOrCreate(['phone_number' => $validated['phone_number']]);

        if ($user->status === 'banned') {
            return response()->json([
                'type'    => 'Account_Banned',
                'message' => 'Your account has been permanently banned.',
            ], 403);
        }
        
        $token = auth('api')->login($user);

        return response()->json([
            'type' => 'OTP_Accepted',
            'message' => 'The otp was correct and accepted',
            'token' => $token,
        ], 200);
    }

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
            new OA\Response(
                response: 401,
                description: "Unauthenticated"
            )
        ]
    )]
    public function logout()
    {
        auth('api')->invalidate();
        return response()->json([
            'type'    => 'Logged_Out',
            'message' => 'Successfully logged out.',
        ]);
    }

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
            new OA\Response(
                response: 401,
                description: "Unauthenticated"
            )
        ]
    )]
    public function refresh()
    {
        return response()->json([
            'type'  => 'Token_Refreshed',
            'token' => auth('api')->refresh(),
        ]);
    }
}

