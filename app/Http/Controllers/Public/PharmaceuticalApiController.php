<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\PublicPharmaceuticalResource;
use App\Models\Pharmaceutical;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PharmaceuticalApiController extends Controller
{
    /**
     * Get list of pharmaceuticals
     */
    #[OA\Get(
        path: "/public/pharmaceuticals",
        tags: ["Pharmaceuticals"],
        summary: "Get list of pharmaceuticals",
        description: "Retrieve a paginated list of pharmaceuticals with filtering and sorting options",
        parameters: [
            new OA\Parameter(
                name: "category_id",
                in: "query",
                description: "Filter by pharmaceutical category ID",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "min_price",
                in: "query",
                description: "Minimum price filter",
                required: false,
                schema: new OA\Schema(type: "number", format: "float", example: 10.50)
            ),
            new OA\Parameter(
                name: "max_price",
                in: "query",
                description: "Maximum price filter",
                required: false,
                schema: new OA\Schema(type: "number", format: "float", example: 100.00)
            ),
            new OA\Parameter(
                name: "status",
                in: "query",
                description: "Filter by status (true/false). Default: true (only active)",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true)
            ),
            new OA\Parameter(
                name: "sort_by",
                in: "query",
                description: "Sort field (price_asc, price_desc, name_asc, name_desc, created_at)",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["price_asc", "price_desc", "name_asc", "name_desc", "created_at"], example: "price_asc")
            ),
            new OA\Parameter(
                name: "sort_dir",
                in: "query",
                description: "Sort direction (asc/desc)",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["asc", "desc"], example: "asc")
            ),
            new OA\Parameter(
                name: "locale",
                in: "query",
                description: "Locale for translations",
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
        $query = Pharmaceutical::with('category');

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('pharmaceutical_category_id', $request->category_id);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by status (default: only active)
        $status = $request->get('status', true);
        if ($status !== null) {
            $query->where('status', filter_var($status, FILTER_VALIDATE_BOOLEAN));
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        // Handle special sort options
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                // Note: Sorting by JSON field name requires custom query
                // For now, we'll sort by created_at
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy($sortBy, $sortDir);
        }

        // Get locale from request or use app default
        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $pharmaceuticals = $query->paginate(15);

        return PublicPharmaceuticalResource::collection($pharmaceuticals);
    }

    /**
     * Get a specific pharmaceutical
     */
    #[OA\Get(
        path: "/public/pharmaceuticals/{id}",
        tags: ["Pharmaceuticals"],
        summary: "Get a specific pharmaceutical",
        description: "Retrieve details of a specific pharmaceutical by ID including category information",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Pharmaceutical ID",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "locale",
                in: "query",
                description: "Locale for translations",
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
                description: "Pharmaceutical not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "Pharmaceutical not found"),
                    ]
                )
            ),
        ]
    )]
    public function show(Request $request, Pharmaceutical $pharmaceutical): JsonResponse
    {
        // Get locale from request or use app default
        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        // Only show active pharmaceuticals in public API
        if (!$pharmaceutical->status) {
            return response()->json([
                'success' => false,
                'message' => 'Pharmaceutical not found',
            ], 404);
        }

        $pharmaceutical->load('category');

        return response()->json([
            'success' => true,
            'data' => new PublicPharmaceuticalResource($pharmaceutical),
        ]);
    }
}
