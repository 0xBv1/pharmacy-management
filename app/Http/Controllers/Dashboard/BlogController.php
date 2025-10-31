<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreBlogRequest;
use App\Http\Requests\Dashboard\UpdateBlogRequest;
use App\Http\Resources\Dashboard\BlogResource;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class BlogController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Blog::with('category');

        if ($request->has('category_id')) {
            $query->where('blog_category_id', $request->category_id);
        }

        if ($request->has('status')) {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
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

        $query->orderBy('created_at', 'desc');

        $blogs = $query->paginate(15);

        return BlogResource::collection($blogs);
    }

    public function store(StoreBlogRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('blogs/banners', 'public');
            $data['banner'] = $bannerPath;
        }

        $data['status'] = $data['status'] ?? true;

        $blog = Blog::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog created successfully',
            'data' => new BlogResource($blog->load('category')),
        ], Response::HTTP_CREATED);
    }

    public function show(Blog $blog): JsonResponse
    {
        $blog->load('category');

        return response()->json([
            'success' => true,
            'data' => new BlogResource($blog),
        ]);
    }

    public function update(UpdateBlogRequest $request, Blog $blog): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $imagePath = $request->file('image')->store('blogs', 'public');
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('banner')) {
            if ($blog->banner) {
                Storage::disk('public')->delete($blog->banner);
            }
            $bannerPath = $request->file('banner')->store('blogs/banners', 'public');
            $data['banner'] = $bannerPath;
        }

        if ($request->has('title')) {
            $existingTitle = $blog->title ?? [];
            $data['title'] = array_merge($existingTitle, $data['title']);
        }

        if ($request->has('description')) {
            $existingDescription = $blog->description ?? [];
            $data['description'] = array_merge($existingDescription, $data['description']);
        }

        $blog->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog updated successfully',
            'data' => new BlogResource($blog->fresh()->load('category')),
        ]);
    }

    public function destroy(Blog $blog): JsonResponse
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        if ($blog->banner) {
            Storage::disk('public')->delete($blog->banner);
        }

        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully',
        ]);
    }
}
