<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreBlogCategoryRequest;
use App\Http\Requests\Dashboard\UpdateBlogCategoryRequest;
use App\Http\Resources\Dashboard\BlogCategoryResource;
use App\Models\BlogCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlogCategoryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = BlogCategory::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereRaw("JSON_EXTRACT(name, '$.ar') LIKE ?", ["%{$search}%"])
                  ->orWhereRaw("JSON_EXTRACT(name, '$.en') LIKE ?", ["%{$search}%"]);
            });
        }

        if ($request->has('status')) {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        $query->withCount('blogs');
        $query->orderBy('created_at', 'desc');

        $categories = $query->paginate(15);

        return BlogCategoryResource::collection($categories);
    }

    public function store(StoreBlogCategoryRequest $request): JsonResponse
    {
        $category = BlogCategory::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Blog category created successfully',
            'data' => new BlogCategoryResource($category),
        ], Response::HTTP_CREATED);
    }

    public function show(BlogCategory $blogCategory): JsonResponse
    {
        $blogCategory->loadCount('blogs');
        return response()->json([
            'success' => true,
            'data' => new BlogCategoryResource($blogCategory),
        ]);
    }

    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blogCategory): JsonResponse
    {
        $data = $request->validated();

        if ($request->has('name')) {
            $existingName = $blogCategory->name ?? [];
            $data['name'] = array_merge($existingName, $data['name']);
        }

        if ($request->has('description')) {
            $existingDescription = $blogCategory->description ?? [];
            $data['description'] = array_merge($existingDescription, $data['description']);
        }

        $blogCategory->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog category updated successfully',
            'data' => new BlogCategoryResource($blogCategory->fresh()),
        ]);
    }

    public function destroy(BlogCategory $blogCategory): JsonResponse
    {
        $blogCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog category deleted successfully',
        ]);
    }
}
