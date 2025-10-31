<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read blog-categories')->only(['index', 'show']);
        $this->middleware('permission:create blog-categories')->only(['create', 'store']);
        $this->middleware('permission:update blog-categories')->only(['edit', 'update']);
        $this->middleware('permission:delete blog-categories')->only(['destroy']);
    }

    public function index(): View
    {
        return view('blog-categories.index');
    }

    public function data(Request $request)
    {
        $query = BlogCategory::query();
        $locale = $request->get('locale') ?? app()->getLocale();
        
        $categories = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $categories->map(function ($category) use ($locale) {
                return [
                    'id' => $category->id,
                    'name' => $category->getTranslation('name', $locale),
                    'description' => $category->getTranslation('description', $locale),
                    'status' => $category->status,
                    'status_text' => $category->status ? __('blogs.active') : __('blogs.inactive'),
                    'created_at' => $category->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $category->updated_at->format('Y-m-d H:i:s'),
                    'actions' => view('blog-categories.partials.actions', ['blogCategory' => $category])->render(),
                ];
            }),
        ]);
    }

    public function create(): View
    {
        return view('blog-categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|array',
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'description' => 'nullable|array',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $validated['status'] ?? true;

        BlogCategory::create($validated);

        return redirect()->route('blog-categories.index')
            ->with('success', __('blogs.category_created'));
    }

    public function edit(BlogCategory $blogCategory): View
    {
        return view('blog-categories.edit', compact('blogCategory'));
    }

    public function update(Request $request, BlogCategory $blogCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|array',
            'name.ar' => 'sometimes|required_with:name|string|max:255',
            'name.en' => 'sometimes|required_with:name|string|max:255',
            'description' => 'nullable|array',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'status' => 'nullable|boolean',
        ]);

        if ($request->has('name')) {
            $existingName = $blogCategory->name ?? [];
            $validated['name'] = array_merge($existingName, $validated['name']);
        }

        $blogCategory->update($validated);

        return redirect()->route('blog-categories.index')
            ->with('success', __('blogs.category_updated'));
    }

    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        $blogCategory->delete();

        return redirect()->route('blog-categories.index')
            ->with('success', __('blogs.category_deleted'));
    }
}
