<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Pharmacy Management API",
    version: "1.0.0",
    description: "API documentation for Pharmacy Management System"
)]
#[OA\Server(
    url: "/api",
    description: "API Server"
)]
#[OA\Tag(
    name: "Pharmaceutical Categories",
    description: "Public pharmaceutical category endpoints"
)]
#[OA\Tag(
    name: "Pharmaceuticals",
    description: "Public pharmaceutical endpoints"
)]
#[OA\Tag(
    name: "Pharmacies",
    description: "Public pharmacy endpoints"
)]
#[OA\Tag(
    name: "Blogs",
    description: "Public blog endpoints"
)]
#[OA\Tag(
    name: "Blog Categories",
    description: "Public blog category endpoints"
)]
#[OA\Tag(
    name: "Pharmaceutical Categories (Dashboard)",
    description: "Dashboard pharmaceutical category management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Pharmaceuticals (Dashboard)",
    description: "Dashboard pharmaceutical management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Pharmacies (Dashboard)",
    description: "Dashboard pharmacy management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Blogs (Dashboard)",
    description: "Dashboard blog management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Blog Categories (Dashboard)",
    description: "Dashboard blog category management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Cities (Dashboard)",
    description: "Dashboard city management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Pharmacy Reviews (Dashboard)",
    description: "Dashboard pharmacy review management endpoints (requires authentication)"
)]
#[OA\Tag(
    name: "Authentication",
    description: "Authentication endpoints"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT",
    description: "Enter your bearer token in the format: Bearer {token}"
)]
abstract class Controller extends BaseController
{
    //
}
