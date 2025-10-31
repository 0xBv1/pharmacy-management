<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StorePharmacyRequest;
use App\Http\Requests\Dashboard\UpdatePharmacyRequest;
use App\Http\Resources\Dashboard\PharmacyResource;
use App\Models\Pharmacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PharmacyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Pharmacy::with('cities');

        // Filter by cities
        if ($request->has('city_ids')) {
            $cityIds = is_array($request->city_ids) ? $request->city_ids : explode(',', $request->city_ids);
            $query->whereHas('cities', function ($q) use ($cityIds) {
                $q->whereIn('cities.id', $cityIds);
            });
        }

        // Filter by min rating
        if ($request->has('min_rating')) {
            $query->where('rate', '>=', $request->min_rating);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        // Search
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

        // Get reviews count
        $query->withCount(['reviews', 'approvedReviews']);

        $pharmacies = $query->paginate(15);

        return PharmacyResource::collection($pharmacies);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePharmacyRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pharmacies', 'public');
            $data['image'] = $imagePath;
        }

        // Handle banner upload
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('pharmacies/banners', 'public');
            $data['banner'] = $bannerPath;
        }

        // Remove city_ids from data array as it's not a model attribute
        $cityIds = $data['city_ids'] ?? [];
        unset($data['city_ids']);

        // Set default status if not provided
        $data['status'] = $data['status'] ?? true;

        $pharmacy = Pharmacy::create($data);

        // Attach cities
        if (!empty($cityIds)) {
            $pharmacy->cities()->attach($cityIds);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pharmacy created successfully',
            'data' => new PharmacyResource($pharmacy->load('cities')),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pharmacy $pharmacy): JsonResponse
    {
        $pharmacy->load(['cities', 'reviews']);
        $pharmacy->loadCount(['reviews', 'approvedReviews']);

        return response()->json([
            'success' => true,
            'data' => new PharmacyResource($pharmacy),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePharmacyRequest $request, Pharmacy $pharmacy): JsonResponse
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($pharmacy->image) {
                Storage::disk('public')->delete($pharmacy->image);
            }

            $imagePath = $request->file('image')->store('pharmacies', 'public');
            $data['image'] = $imagePath;
        }

        // Handle banner upload
        if ($request->hasFile('banner')) {
            // Delete old banner if exists
            if ($pharmacy->banner) {
                Storage::disk('public')->delete($pharmacy->banner);
            }

            $bannerPath = $request->file('banner')->store('pharmacies/banners', 'public');
            $data['banner'] = $bannerPath;
        }

        // Handle city_ids update
        $cityIds = $data['city_ids'] ?? null;
        if ($cityIds !== null) {
            unset($data['city_ids']);
            $pharmacy->cities()->sync($cityIds);
        }

        $pharmacy->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Pharmacy updated successfully',
            'data' => new PharmacyResource($pharmacy->fresh()->load('cities')),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pharmacy $pharmacy): JsonResponse
    {
        // Delete images if exist
        if ($pharmacy->image) {
            Storage::disk('public')->delete($pharmacy->image);
        }
        if ($pharmacy->banner) {
            Storage::disk('public')->delete($pharmacy->banner);
        }

        $pharmacy->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pharmacy deleted successfully',
        ]);
    }
}
