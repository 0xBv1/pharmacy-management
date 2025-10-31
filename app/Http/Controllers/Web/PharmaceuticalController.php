<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pharmaceutical;
use App\Models\PharmaceuticalCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PharmaceuticalController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read pharmaceuticals')->only(['index', 'show']);
        $this->middleware('permission:create pharmaceuticals')->only(['create', 'store']);
        $this->middleware('permission:update pharmaceuticals')->only(['edit', 'update']);
        $this->middleware('permission:delete pharmaceuticals')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('pharmaceuticals.index');
    }

    /**
     * Get data for DataTables.
     */
    public function data(Request $request)
    {
        $query = Pharmaceutical::with('category');

        // Get locale
        $locale = $request->get('locale') ?? app()->getLocale();
        
        $pharmaceuticals = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $pharmaceuticals->map(function ($pharmaceutical) use ($locale) {
                $pharmaceutical->load('category');
                return [
                    'id' => $pharmaceutical->id,
                    'name' => $pharmaceutical->getTranslation('name', $locale),
                    'category' => $pharmaceutical->category ? $pharmaceutical->category->getTranslation('name', $locale) : '-',
                    'price' => number_format($pharmaceutical->price, 2),
                    'status' => $pharmaceutical->status,
                    'status_text' => $pharmaceutical->status ? __('pharmaceuticals.active') : __('pharmaceuticals.inactive'),
                    'image' => $pharmaceutical->image ? asset('storage/' . $pharmaceutical->image) : null,
                    'created_at' => $pharmaceutical->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $pharmaceutical->updated_at->format('Y-m-d H:i:s'),
                    'actions' => view('pharmaceuticals.partials.actions', compact('pharmaceutical'))->render(),
                ];
            }),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = PharmaceuticalCategory::where('status', true)->get();
        return view('pharmaceuticals.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pharmaceutical_category_id' => 'required|exists:pharmaceutical_categories,id',
            'name' => 'required|array',
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'description' => 'nullable|array',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('pharmaceuticals', 'public');
        }

        $validated['status'] = $validated['status'] ?? true;

        Pharmaceutical::create($validated);

        return redirect()->route('pharmaceuticals.index')
            ->with('success', __('pharmaceuticals.pharmaceutical_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Pharmaceutical $pharmaceutical): View
    {
        $pharmaceutical->load('category');
        return view('pharmaceuticals.show', compact('pharmaceutical'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pharmaceutical $pharmaceutical): View
    {
        $categories = PharmaceuticalCategory::where('status', true)->get();
        return view('pharmaceuticals.edit', compact('pharmaceutical', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pharmaceutical $pharmaceutical): RedirectResponse
    {
        $validated = $request->validate([
            'pharmaceutical_category_id' => 'sometimes|exists:pharmaceutical_categories,id',
            'name' => 'sometimes|array',
            'name.ar' => 'sometimes|required_with:name|string|max:255',
            'name.en' => 'sometimes|required_with:name|string|max:255',
            'description' => 'nullable|array',
            'description.ar' => 'nullable|string|max:1000',
            'description.en' => 'nullable|string|max:1000',
            'price' => 'sometimes|numeric|min:0|max:999999.99',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($pharmaceutical->image) {
                Storage::disk('public')->delete($pharmaceutical->image);
            }
            $validated['image'] = $request->file('image')->store('pharmaceuticals', 'public');
        }

        $pharmaceutical->update($validated);

        return redirect()->route('pharmaceuticals.index')
            ->with('success', __('pharmaceuticals.pharmaceutical_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pharmaceutical $pharmaceutical): RedirectResponse
    {
        if ($pharmaceutical->image) {
            Storage::disk('public')->delete($pharmaceutical->image);
        }

        $pharmaceutical->delete();

        return redirect()->route('pharmaceuticals.index')
            ->with('success', __('pharmaceuticals.pharmaceutical_deleted'));
    }
}
