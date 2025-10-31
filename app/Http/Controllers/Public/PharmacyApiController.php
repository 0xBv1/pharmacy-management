<?php

namespace App\Http\Controllers\Public;

use App\Events\PharmacyReviewApproved;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StorePharmacyReviewRequest;
use App\Http\Resources\Public\PublicPharmacyResource;
use App\Models\Pharmacy;
use App\Models\PharmacyReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\RateLimiter;
use OpenApi\Attributes as OA;

class PharmacyApiController extends Controller
{
    /**
     * Get list of pharmacies
     */
    #[OA\Get(
        path: "/public/pharmacies",
        tags: ["Pharmacies"],
        summary: "Get list of pharmacies",
        description: "Retrieve a paginated list of active pharmacies with filtering and sorting options",
        parameters: [
            new OA\Parameter(
                name: "cities",
                in: "query",
                description: "Filter by city IDs (comma-separated or array)",
                required: false,
                schema: new OA\Schema(type: "string", example: "1,2,3")
            ),
            new OA\Parameter(
                name: "min_rating",
                in: "query",
                description: "Minimum rating filter",
                required: false,
                schema: new OA\Schema(type: "number", format: "float", example: 4.0)
            ),
            new OA\Parameter(
                name: "query",
                in: "query",
                description: "Search by pharmacy name only",
                required: false,
                schema: new OA\Schema(type: "string", example: "Pharmacy Name")
            ),
            new OA\Parameter(
                name: "search",
                in: "query",
                description: "Advanced search by name or address",
                required: false,
                schema: new OA\Schema(type: "string", example: "Main Street")
            ),
            new OA\Parameter(
                name: "sort_by",
                in: "query",
                description: "Sort field (rating, name, created_at)",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["rating", "name", "created_at"], example: "rating")
            ),
            new OA\Parameter(
                name: "sort_dir",
                in: "query",
                description: "Sort direction",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["asc", "desc"], example: "desc")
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
        $query = Pharmacy::with('cities')->where('status', true);

        // Filter by cities (multiple)
        if ($request->has('cities')) {
            $cityIds = is_array($request->cities) ? $request->cities : explode(',', $request->cities);
            $query->whereHas('cities', function ($q) use ($cityIds) {
                $q->whereIn('cities.id', $cityIds);
            });
        }

        // Filter by min rating
        if ($request->has('min_rating')) {
            $query->where('rate', '>=', $request->min_rating);
        }

        // Basic search (name only)
        if ($request->has('query')) {
            $search = $request->query;
            $query->where('name', 'LIKE', "%{$search}%");
        }

        // Advanced search (name OR address)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%");
            });
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        
        if ($sortBy === 'rating') {
            $query->orderBy('rate', $sortDir);
        } elseif ($sortBy === 'name') {
            $query->orderBy('name', $sortDir);
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        // Get locale from request
        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        // Get approved reviews count
        $query->withCount('approvedReviews');

        $pharmacies = $query->paginate(15);

        return PublicPharmacyResource::collection($pharmacies)->additional([
            'meta' => [
                'locale' => $locale,
            ],
        ]);
    }

    /**
     * Get a specific pharmacy
     */
    #[OA\Get(
        path: "/public/pharmacies/{id}",
        tags: ["Pharmacies"],
        summary: "Get a specific pharmacy",
        description: "Retrieve details of a specific pharmacy by ID including cities and reviews",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Pharmacy ID",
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
                description: "Pharmacy not found",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "Pharmacy not found"),
                    ]
                )
            ),
        ]
    )]
    public function show(Request $request, Pharmacy $pharmacy): JsonResponse
    {
        // Only show active pharmacies
        if (!$pharmacy->status) {
            return response()->json([
                'success' => false,
                'message' => 'Pharmacy not found',
            ], 404);
        }

        // Get locale from request
        $locale = $request->get('locale') ?? app()->getLocale();
        app()->setLocale($locale);

        $pharmacy->load(['cities', 'approvedReviews']);
        $pharmacy->loadCount('approvedReviews');

        return response()->json([
            'success' => true,
            'data' => new PublicPharmacyResource($pharmacy),
            'meta' => [
                'locale' => $locale,
            ],
        ]);
    }

    /**
     * Submit a review for a pharmacy
     */
    #[OA\Post(
        path: "/public/pharmacies/{id}/reviews",
        tags: ["Pharmacies"],
        summary: "Submit a pharmacy review",
        description: "Submit a review for a pharmacy. Reviews require approval before being published. Rate limited to 5 submissions per hour per IP.",
        security: [],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Pharmacy ID",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "rate"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe", maxLength: 255),
                    new OA\Property(property: "rate", type: "integer", example: 5, minimum: 1, maximum: 5),
                    new OA\Property(property: "comment", type: "string", nullable: true, example: "Great service!", maxLength: 1000),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Review submitted successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Review submitted successfully. It will be published after approval."),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "id", type: "integer", example: 1),
                                new OA\Property(property: "name", type: "string", example: "John Doe"),
                                new OA\Property(property: "rate", type: "integer", example: 5),
                                new OA\Property(property: "comment", type: "string", nullable: true),
                                new OA\Property(property: "status", type: "boolean", example: false),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Bad request - cannot submit review",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: false),
                        new OA\Property(property: "message", type: "string", example: "Cannot submit review for inactive pharmacy"),
                    ]
                )
            ),
            new OA\Response(
                response: 429,
                description: "Too many requests",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Too many review submissions. Please try again in {seconds} seconds."),
                    ]
                )
            ),
        ]
    )]
    public function submitReview(StorePharmacyReviewRequest $request, Pharmacy $pharmacy): JsonResponse
    {
        // Only allow reviews for active pharmacies
        if (!$pharmacy->status) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot submit review for inactive pharmacy',
            ], 400);
        }

        // Rate limiting is handled in StorePharmacyReviewRequest
        // Hit the rate limiter after successful authorization
        $pharmacyId = $pharmacy->id;
        $key = 'submit-review-for-pharmacy-' . $pharmacyId . '-' . $request->ip();
        RateLimiter::hit($key, 3600); // 1 hour

        $validated = $request->validated();

        // Create review (pending approval by default)
        $review = PharmacyReview::create([
            'pharmacy_id' => $pharmacy->id,
            'name' => $validated['name'],
            'rate' => $validated['rate'],
            'comment' => $validated['comment'] ?? null,
            'status' => false, // Needs approval
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully. It will be published after approval.',
            'data' => [
                'id' => $review->id,
                'name' => $review->name,
                'rate' => $review->rate,
                'comment' => $review->comment,
                'status' => $review->status,
            ],
        ], 201);
    }
}
