<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\PublicPharmaceuticalCategoryResource;
use App\Models\PharmaceuticalCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PharmaceuticalCategoryApiController extends Controller
{
    /**
     * Get list of pharmaceutical categories
     */
    #[OA\Get(
        path: "/public/pharmaceutical-categories",
        tags: ["Pharmaceutical Categories"],
        summary: "Get list of pharmaceutical categories",
        description: "Retrieve a paginated list of pharmaceutical categories. Only active categories are shown by default.",
        parameters: [
            new OA\Parameter(
                name: "status",
                in: "query",
                description: "Filter by status (true/false)",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true)
            ),
            new OA\Parameter(
                name: "locale",
                in: "query",
                description: "Locale for translations (e.g., 'en', 'ar')",
                required: false,
                schema: new OA\Schema(type: "string", example: "en")
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Successful response",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "data", type: "array", items: new OA\Items(type: "object")),
                    ]
                )
            ),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = PharmaceuticalCategory::query();

        // Filter by status (default: only active)
        $status = $request->get('status', true);
        if ($status !== null) {
            $query->where('status', filter_var($status, FILTER_VALIDATE_BOOLEAN));
        }

        // Order by creation date
        $query->orderBy('created_at', 'desc');

        // Get locale from request or use app default
        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $categories = $query->get();

        return PublicPharmaceuticalCategoryResource::collection($categories);
    }

    /**
     * Get a specific pharmaceutical category
     */
    #[OA\Get(
        path: "/public/pharmaceutical-categories/{id}",
        tags: ["Pharmaceutical Categories"],
        summary: "Get a specific pharmaceutical category",
        description: "Retrieve details of a specific pharmaceutical category by ID",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Category ID",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "locale",
                in: "query",
                description: "Locale for translations (e.g., 'en', 'ar')",
                required: false,
                schema: new OA\Schema(type: "string", example: "en")
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Successful response",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "data", type: "object"),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Category not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "Category not found"),
                    ]
                )
            ),
        ]
    )]
    public function show(Request $request, PharmaceuticalCategory $pharmaceuticalCategory): JsonResponse
    {
        // Get locale from request or use app default
        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        // Only show active categories in public API
        if (!$pharmaceuticalCategory->status) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PublicPharmaceuticalCategoryResource($pharmaceuticalCategory),
        ]);
    }
}
