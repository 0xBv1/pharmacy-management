<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Pharmacy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read pharmacies')->only(['index', 'show']);
        $this->middleware('permission:create pharmacies')->only(['create', 'store']);
        $this->middleware('permission:update pharmacies')->only(['edit', 'update']);
        $this->middleware('permission:delete pharmacies')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('pharmacies.index');
    }

    /**
     * Get data for DataTables.
     */
    public function data(Request $request)
    {
        $query = Pharmacy::with('cities');

        // Get locale
        $locale = $request->get('locale') ?? app()->getLocale();
        
        $pharmacies = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $pharmacies->map(function ($pharmacy) use ($locale) {
                return [
                    'id' => $pharmacy->id,
                    'name' => $pharmacy->name,
                    'cities' => $pharmacy->cities->map(function ($city) use ($locale) {
                        return $city->getTranslation('name', $locale);
                    })->implode(', '),
                    'address' => $pharmacy->address,
                    'rate' => number_format($pharmacy->rate, 2),
                    'phone_number' => $pharmacy->phone_number,
                    'status' => $pharmacy->status,
                    'status_text' => $pharmacy->status ? __('pharmacies.active') : __('pharmacies.inactive'),
                    'image' => $pharmacy->image ? asset('storage/' . $pharmacy->image) : null,
                    'created_at' => $pharmacy->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $pharmacy->updated_at->format('Y-m-d H:i:s'),
                    'actions' => view('pharmacies.partials.actions', compact('pharmacy'))->render(),
                ];
            }),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $cities = City::all();
        return view('pharmacies.create', compact('cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'address' => 'required|string',
            'phone_number' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'city_ids' => 'required|array|min:1',
            'city_ids.*' => 'required|exists:cities,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('pharmacies', 'public');
        }

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('pharmacies/banners', 'public');
        }

        $validated['status'] = $validated['status'] ?? true;

        $cityIds = $validated['city_ids'];
        unset($validated['city_ids']);

        $pharmacy = Pharmacy::create($validated);
        $pharmacy->cities()->attach($cityIds);

        return redirect()->route('pharmacies.index')
            ->with('success', __('pharmacies.pharmacy_created'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pharmacy $pharmacy): View
    {
        $pharmacy->load('cities');
        $cities = City::all();
        return view('pharmacies.edit', compact('pharmacy', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pharmacy $pharmacy): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'address' => 'sometimes|string',
            'phone_number' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'city_ids' => 'sometimes|array|min:1',
            'city_ids.*' => 'required|exists:cities,id',
        ]);

        if ($request->hasFile('image')) {
            if ($pharmacy->image) {
                Storage::disk('public')->delete($pharmacy->image);
            }
            $validated['image'] = $request->file('image')->store('pharmacies', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($pharmacy->banner) {
                Storage::disk('public')->delete($pharmacy->banner);
            }
            $validated['banner'] = $request->file('banner')->store('pharmacies/banners', 'public');
        }

        if (isset($validated['city_ids'])) {
            $cityIds = $validated['city_ids'];
            unset($validated['city_ids']);
            $pharmacy->cities()->sync($cityIds);
        }

        $pharmacy->update($validated);

        return redirect()->route('pharmacies.index')
            ->with('success', __('pharmacies.pharmacy_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pharmacy $pharmacy): RedirectResponse
    {
        if ($pharmacy->image) {
            Storage::disk('public')->delete($pharmacy->image);
        }
        if ($pharmacy->banner) {
            Storage::disk('public')->delete($pharmacy->banner);
        }

        $pharmacy->delete();

        return redirect()->route('pharmacies.index')
            ->with('success', __('pharmacies.pharmacy_deleted'));
    }
}
