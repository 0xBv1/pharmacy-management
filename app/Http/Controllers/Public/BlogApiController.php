<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\PublicBlogResource;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class BlogApiController extends Controller
{
    /**
     * Get list of blogs
     */
    #[OA\Get(
        path: "/public/blogs",
        tags: ["Blogs"],
        summary: "Get list of blogs",
        description: "Retrieve a paginated list of published blogs with filtering and sorting options",
        parameters: [
            new OA\Parameter(
                name: "category_id",
                in: "query",
                description: "Filter by blog category ID",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "date_from",
                in: "query",
                description: "Filter blogs published from this date (YYYY-MM-DD)",
                required: false,
                schema: new OA\Schema(type: "string", format: "date", example: "2024-01-01")
            ),
            new OA\Parameter(
                name: "date_to",
                in: "query",
                description: "Filter blogs published until this date (YYYY-MM-DD)",
                required: false,
                schema: new OA\Schema(type: "string", format: "date", example: "2024-12-31")
            ),
            new OA\Parameter(
                name: "search",
                in: "query",
                description: "Search in blog title and description",
                required: false,
                schema: new OA\Schema(type: "string", example: "health tips")
            ),
            new OA\Parameter(
                name: "sort_by",
                in: "query",
                description: "Sort option (latest, oldest, title)",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["latest", "oldest", "title"], example: "latest")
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
                        new OA\Property(property: "meta", type: "object"),
                    ]
                )
            ),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Blog::with('category')->where('status', true);

        if ($request->has('category_id')) {
            $query->where('blog_category_id', $request->category_id);
        }

        if ($request->has('date_from')) {
            $query->whereDate('published_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('published_at', '<=', $request->date_to);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereRaw("JSON_EXTRACT(title, '$.ar') LIKE ?", ["%{$search}%"])
                  ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%{$search}%"])
                  ->orWhereRaw("JSON_EXTRACT(description, '$.ar') LIKE ?", ["%{$search}%"])
                  ->orWhereRaw("JSON_EXTRACT(description, '$.en') LIKE ?", ["%{$search}%"]);
            });
        }

        $sortBy = $request->get('sort_by', 'latest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'title':
                $query->orderByRaw("JSON_EXTRACT(title, '$.{$request->get('locale', 'en')}') ASC");
                break;
            case 'latest':
            default:
                $query->orderBy('published_at', 'desc');
                break;
        }

        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $blogs = $query->paginate(15);

        return PublicBlogResource::collection($blogs)->additional([
            'meta' => [
                'locale' => $locale,
            ],
        ]);
    }

    /**
     * Get a specific blog
     */
    #[OA\Get(
        path: "/public/blogs/{id}",
        tags: ["Blogs"],
        summary: "Get a specific blog",
        description: "Retrieve details of a specific blog by ID including category information",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Blog ID",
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
                description: "Blog not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "Blog not found"),
                    ]
                )
            ),
        ]
    )]
    public function show(Request $request, Blog $blog): JsonResponse
    {
        if (!$blog->status) {
            return response()->json([
                'success' => false,
                'message' => 'Blog not found',
            ], 404);
        }

        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $blog->load('category');

        return response()->json([
            'success' => true,
            'data' => new PublicBlogResource($blog),
            'meta' => [
                'locale' => $locale,
            ],
        ]);
    }
}
