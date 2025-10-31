<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CityController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read cities')->only(['index', 'show']);
        $this->middleware('permission:create cities')->only(['create', 'store']);
        $this->middleware('permission:update cities')->only(['edit', 'update']);
        $this->middleware('permission:delete cities')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('cities.index');
    }

    /**
     * Get data for DataTables.
     */
    public function data(Request $request)
    {
        $query = City::query();

        // Get locale
        $locale = $request->get('locale') ?? app()->getLocale();
        
        $cities = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $cities->map(function ($city) use ($locale) {
                return [
                    'id' => $city->id,
                    'name' => $city->getTranslation('name', $locale),
                    'created_at' => $city->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $city->updated_at->format('Y-m-d H:i:s'),
                    'actions' => view('cities.partials.actions', compact('city'))->render(),
                ];
            }),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('cities.create');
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
        ]);

        City::create($validated);

        return redirect()->route('cities.index')
            ->with('success', __('cities.city_created'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city): View
    {
        return view('cities.edit', compact('city'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|array',
            'name.ar' => 'sometimes|required_with:name|string|max:255',
            'name.en' => 'sometimes|required_with:name|string|max:255',
        ]);

        if ($request->has('name')) {
            $existingName = $city->name ?? [];
            $validated['name'] = array_merge($existingName, $validated['name']);
        }

        $city->update($validated);

        return redirect()->route('cities.index')
            ->with('success', __('cities.city_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city): RedirectResponse
    {
        $city->delete();

        return redirect()->route('cities.index')
            ->with('success', __('cities.city_deleted'));
    }
}
