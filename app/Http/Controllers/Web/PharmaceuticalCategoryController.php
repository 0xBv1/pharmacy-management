<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PharmaceuticalCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PharmaceuticalCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read pharmaceutical-categories')->only(['index', 'show']);
        $this->middleware('permission:create pharmaceutical-categories')->only(['create', 'store']);
        $this->middleware('permission:update pharmaceutical-categories')->only(['edit', 'update']);
        $this->middleware('permission:delete pharmaceutical-categories')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('pharmaceuticals.categories.index');
    }

    /**
     * Get data for DataTables.
     */
    public function data(Request $request)
    {
        $query = PharmaceuticalCategory::query();

        // Get locale
        $locale = $request->get('locale') ?? app()->getLocale();
        
        $categories = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $categories->map(function ($category) use ($locale) {
                return [
                    'id' => $category->id,
                    'name' => $category->getTranslation('name', $locale),
                    'description' => $category->getTranslation('description', $locale),
                    'status' => $category->status,
                    'status_text' => $category->status ? __('pharmaceuticals.active') : __('pharmaceuticals.inactive'),
                    'image' => $category->image ? asset('storage/' . $category->image) : null,
                    'created_at' => $category->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $category->updated_at->format('Y-m-d H:i:s'),
                    'actions' => view('pharmaceuticals.categories.partials.actions', compact('category'))->render(),
                ];
            }),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pharmaceuticals.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('pharmaceutical-categories', 'public');
        }

        $validated['status'] = $validated['status'] ?? true;

        PharmaceuticalCategory::create($validated);

        return redirect()->route('pharmaceutical-categories.index')
            ->with('success', __('pharmaceuticals.category_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(PharmaceuticalCategory $pharmaceuticalCategory): View
    {
        return view('pharmaceuticals.categories.show', compact('pharmaceuticalCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PharmaceuticalCategory $pharmaceuticalCategory): View
    {
        return view('pharmaceuticals.categories.edit', compact('pharmaceuticalCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PharmaceuticalCategory $pharmaceuticalCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|array',
            'name.ar' => 'sometimes|required_with:name|string|max:255',
            'name.en' => 'sometimes|required_with:name|string|max:255',
            'description' => 'nullable|array',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($pharmaceuticalCategory->image) {
                Storage::disk('public')->delete($pharmaceuticalCategory->image);
            }
            $validated['image'] = $request->file('image')->store('pharmaceutical-categories', 'public');
        }

        $pharmaceuticalCategory->update($validated);

        return redirect()->route('pharmaceutical-categories.index')
            ->with('success', __('pharmaceuticals.category_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PharmaceuticalCategory $pharmaceuticalCategory): RedirectResponse
    {
        if ($pharmaceuticalCategory->image) {
            Storage::disk('public')->delete($pharmaceuticalCategory->image);
        }

        $pharmaceuticalCategory->delete();

        return redirect()->route('pharmaceutical-categories.index')
            ->with('success', __('pharmaceuticals.category_deleted'));
    }
}
