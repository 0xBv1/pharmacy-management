<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read blogs')->only(['index', 'show']);
        $this->middleware('permission:create blogs')->only(['create', 'store']);
        $this->middleware('permission:update blogs')->only(['edit', 'update']);
        $this->middleware('permission:delete blogs')->only(['destroy']);
    }

    public function index(): View
    {
        return view('blogs.index');
    }

    public function data(Request $request)
    {
        $query = Blog::with('category');
        $locale = $request->get('locale') ?? app()->getLocale();
        
        $blogs = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $blogs->map(function ($blog) use ($locale) {
                return [
                    'id' => $blog->id,
                    'title' => $blog->getTranslation('title', $locale),
                    'category' => $blog->category ? $blog->category->getTranslation('name', $locale) : '-',
                    'status' => $blog->status,
                    'status_text' => $blog->status ? __('blogs.active') : __('blogs.inactive'),
                    'published_at' => $blog->published_at ? $blog->published_at->format('Y-m-d H:i:s') : '-',
                    'image' => $blog->image ? asset('storage/' . $blog->image) : null,
                    'created_at' => $blog->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $blog->updated_at->format('Y-m-d H:i:s'),
                    'actions' => view('blogs.partials.actions', compact('blog'))->render(),
                ];
            }),
        ]);
    }

    public function create(): View
    {
        $categories = BlogCategory::where('status', true)->get();
        return view('blogs.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blog_category_id' => 'required|exists:blog_categories,id',
            'title' => 'required|array',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description' => 'required|array',
            'description.ar' => 'required|string',
            'description.en' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('blogs/banners', 'public');
        }

        $validated['status'] = $validated['status'] ?? true;

        Blog::create($validated);

        return redirect()->route('blogs.index')
            ->with('success', __('blogs.blog_created'));
    }

    public function edit(Blog $blog): View
    {
        $blog->load('category');
        $categories = BlogCategory::where('status', true)->get();
        return view('blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'blog_category_id' => 'sometimes|exists:blog_categories,id',
            'title' => 'sometimes|array',
            'title.ar' => 'sometimes|required_with:title|string|max:255',
            'title.en' => 'sometimes|required_with:title|string|max:255',
            'description' => 'sometimes|array',
            'description.ar' => 'sometimes|required_with:description|string',
            'description.en' => 'sometimes|required_with:description|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($blog->banner) {
                Storage::disk('public')->delete($blog->banner);
            }
            $validated['banner'] = $request->file('banner')->store('blogs/banners', 'public');
        }

        if ($request->has('title')) {
            $existingTitle = $blog->title ?? [];
            $validated['title'] = array_merge($existingTitle, $validated['title']);
        }

        if ($request->has('description')) {
            $existingDescription = $blog->description ?? [];
            $validated['description'] = array_merge($existingDescription, $validated['description']);
        }

        $blog->update($validated);

        return redirect()->route('blogs.index')
            ->with('success', __('blogs.blog_updated'));
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        if ($blog->banner) {
            Storage::disk('public')->delete($blog->banner);
        }

        $blog->delete();

        return redirect()->route('blogs.index')
            ->with('success', __('blogs.blog_deleted'));
    }
}
