<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Xicar API Documentation",
    description: "Complete REST API documentation for Xicar server application"
)]
#[OA\Server(
    url: "/api",
    description: "API Server base URL"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    name: "Authorization",
    in: "header",
    bearerFormat: "JWT",
    scheme: "bearer"
)]
abstract class Controller
{
    //
}

