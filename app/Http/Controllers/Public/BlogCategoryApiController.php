<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\PublicBlogCategoryResource;
use App\Models\BlogCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class BlogCategoryApiController extends Controller
{
    /**
     * Get list of blog categories
     */
    #[OA\Get(
        path: "/public/blog-categories",
        tags: ["Blog Categories"],
        summary: "Get list of blog categories",
        description: "Retrieve a paginated list of active blog categories with blog count",
        parameters: [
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
        $query = BlogCategory::where('status', true);

        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $query->withCount('blogs');
        $query->orderBy('created_at', 'desc');

        $categories = $query->paginate(15);

        return PublicBlogCategoryResource::collection($categories);
    }

    /**
     * Get a specific blog category
     */
    #[OA\Get(
        path: "/public/blog-categories/{id}",
        tags: ["Blog Categories"],
        summary: "Get a specific blog category",
        description: "Retrieve details of a specific blog category by ID including related blogs",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Blog category ID",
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
                        new OA\Property(property: "meta", type: "object"),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Blog category not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "Blog category not found"),
                    ]
                )
            ),
        ]
    )]
    public function show(Request $request, BlogCategory $blogCategory): JsonResponse
    {
        if (!$blogCategory->status) {
            return response()->json([
                'success' => false,
                'message' => 'Blog category not found',
            ], 404);
        }

        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $blogCategory->load(['blogs' => function ($query) {
            $query->where('status', true)
                  ->orderBy('published_at', 'desc')
                  ->limit(10);
        }]);
        $blogCategory->loadCount('blogs');

        return response()->json([
            'success' => true,
            'data' => new PublicBlogCategoryResource($blogCategory),
            'meta' => [
                'locale' => $locale,
            ],
        ]);
    }
}
