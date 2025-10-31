<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StorePharmaceuticalRequest;
use App\Http\Requests\Dashboard\UpdatePharmaceuticalRequest;
use App\Http\Resources\Dashboard\PharmaceuticalResource;
use App\Models\Pharmaceutical;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;

class PharmaceuticalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Pharmaceutical::with('category');

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('pharmaceutical_category_id', $request->category_id);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        // Order by
        $orderBy = $request->get('order_by', 'created_at');
        $orderDir = $request->get('order_dir', 'desc');
        $query->orderBy($orderBy, $orderDir);

        $pharmaceuticals = $query->paginate(15);

        return PharmaceuticalResource::collection($pharmaceuticals);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePharmaceuticalRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pharmaceuticals', 'public');
            $data['image'] = $imagePath;
        }

        $pharmaceutical = Pharmaceutical::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Pharmaceutical created successfully',
            'data' => new PharmaceuticalResource($pharmaceutical->load('category')),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pharmaceutical $pharmaceutical): JsonResponse
    {
        $pharmaceutical->load('category');

        return response()->json([
            'success' => true,
            'data' => new PharmaceuticalResource($pharmaceutical),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePharmaceuticalRequest $request, Pharmaceutical $pharmaceutical): JsonResponse
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($pharmaceutical->image) {
                Storage::disk('public')->delete($pharmaceutical->image);
            }

            $imagePath = $request->file('image')->store('pharmaceuticals', 'public');
            $data['image'] = $imagePath;
        }

        // Handle name and description updates (merge with existing if partial update)
        if ($request->has('name')) {
            $existingName = $pharmaceutical->name ?? [];
            $data['name'] = array_merge($existingName, $data['name']);
        }

        if ($request->has('description')) {
            $existingDescription = $pharmaceutical->description ?? [];
            $data['description'] = array_merge($existingDescription, $data['description']);
        }

        $pharmaceutical->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Pharmaceutical updated successfully',
            'data' => new PharmaceuticalResource($pharmaceutical->fresh()->load('category')),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pharmaceutical $pharmaceutical): JsonResponse
    {
        // Delete image if exists
        if ($pharmaceutical->image) {
            Storage::disk('public')->delete($pharmaceutical->image);
        }

        $pharmaceutical->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pharmaceutical deleted successfully',
        ]);
    }
}
