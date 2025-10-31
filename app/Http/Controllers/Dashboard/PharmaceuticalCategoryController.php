<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StorePharmaceuticalCategoryRequest;
use App\Http\Requests\Dashboard\UpdatePharmaceuticalCategoryRequest;
use App\Http\Resources\Dashboard\PharmaceuticalCategoryResource;
use App\Models\PharmaceuticalCategory;
use App\Repositories\PharmaceuticalCategoryRepository;
use App\Services\PharmaceuticalCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class PharmaceuticalCategoryController extends Controller
{
    public function __construct(
        protected PharmaceuticalCategoryRepository $repository,
        protected PharmaceuticalCategoryService $service
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = $this->repository->query()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return PharmaceuticalCategoryResource::collection($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePharmaceuticalCategoryRequest $request): JsonResponse
    {
        $category = $this->service->create($request->validated(), $request);

        return response()->json([
            'success' => true,
            'message' => 'Pharmaceutical category created successfully',
            'data' => new PharmaceuticalCategoryResource($category),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(PharmaceuticalCategory $pharmaceuticalCategory): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new PharmaceuticalCategoryResource($pharmaceuticalCategory),
        ]);
    }

    /**
     * Update a pharmaceutical category
     */
    #[OA\Put(
        path: "/dashboard/pharmaceutical-categories/{id}",
        tags: ["Pharmaceutical Categories (Dashboard)"],
        summary: "Update a pharmaceutical category",
        description: "Update an existing pharmaceutical category. Requires authentication and 'update pharmaceutical-categories' permission.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Category ID",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "object", nullable: true),
                    new OA\Property(property: "description", type: "object", nullable: true),
                    new OA\Property(property: "status", type: "boolean", nullable: true),
                    new OA\Property(property: "image", type: "string", format: "binary", nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Category updated successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Pharmaceutical category updated successfully"),
                        new OA\Property(property: "data", type: "object"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated"),
            new OA\Response(response: 403, description: "Forbidden - insufficient permissions"),
            new OA\Response(response: 404, description: "Category not found"),
            new OA\Response(response: 422, description: "Validation error"),
        ]
    )]
    public function update(UpdatePharmaceuticalCategoryRequest $request, PharmaceuticalCategory $pharmaceuticalCategory): JsonResponse
    {
        $category = $this->service->update($pharmaceuticalCategory, $request->validated(), $request);

        return response()->json([
            'success' => true,
            'message' => 'Pharmaceutical category updated successfully',
            'data' => new PharmaceuticalCategoryResource($category),
        ]);
    }

    /**
     * Delete a pharmaceutical category
     */
    #[OA\Delete(
        path: "/dashboard/pharmaceutical-categories/{id}",
        tags: ["Pharmaceutical Categories (Dashboard)"],
        summary: "Delete a pharmaceutical category",
        description: "Delete a pharmaceutical category. Requires authentication and 'delete pharmaceutical-categories' permission.",
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "Category ID",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Category deleted successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Pharmaceutical category deleted successfully"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated"),
            new OA\Response(response: 403, description: "Forbidden - insufficient permissions"),
            new OA\Response(response: 404, description: "Category not found"),
        ]
    )]
    public function destroy(PharmaceuticalCategory $pharmaceuticalCategory): JsonResponse
    {
        $this->service->delete($pharmaceuticalCategory);

        return response()->json([
            'success' => true,
            'message' => 'Pharmaceutical category deleted successfully',
        ]);
    }
}
