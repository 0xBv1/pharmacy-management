<?php

namespace App\Http\Controllers\Dashboard;

use App\Events\PharmacyReviewApproved;
use App\Http\Controllers\Controller;
use App\Models\PharmacyReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\PharmacyReviewResource;
use App\Http\Resources\PharmacyReviewCollection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PharmacyReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PharmacyReview::with('pharmacy');

        // Filter by pharmacy
        if ($request->has('pharmacy_id')) {
            $query->where('pharmacy_id', $request->pharmacy_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        // Filter by rating
        if ($request->has('rate')) {
            $query->where('rate', $request->rate);
        }

        // Order by
        $query->orderBy('created_at', 'desc');

        $reviews = $query->paginate(15);

        return PharmacyReviewResource::collection($reviews);
    }

    /**
     * Approve a review.
     */
    public function approve(PharmacyReview $review): JsonResponse
    {
        if ($review->status) {
            return response()->json([
                'success' => false,
                'message' => 'Review is already approved',
            ], Response::HTTP_BAD_REQUEST);
        }

        DB::transaction(function () use ($review) {
            $review->update(['status' => true]);
            
            // Fire event to recalculate pharmacy rating
            event(new PharmacyReviewApproved($review));
        });

        return response()->json([
            'success' => true,
            'message' => 'Review approved successfully',
            'data' => [
                'id' => $review->id,
                'status' => $review->status,
            ],
        ]);
    }

    /**
     * Reject a review.
     */
    public function reject(PharmacyReview $review): JsonResponse
    {
        if (!$review->status) {
            return response()->json([
                'success' => false,
                'message' => 'Review is already rejected',
            ], Response::HTTP_BAD_REQUEST);
        }

        DB::transaction(function () use ($review) {
            $review->update(['status' => false]);
            
            // Recalculate pharmacy rating after rejection
            $review->pharmacy->calculateAverageRating();
        });

        return response()->json([
            'success' => true,
            'message' => 'Review rejected successfully',
            'data' => [
                'id' => $review->id,
                'status' => $review->status,
            ],
        ]);
    }

    /**
     * Delete a review.
     */
    public function destroy(PharmacyReview $review): JsonResponse
    {
        $pharmacy = $review->pharmacy;
        
        $review->delete();

        // Recalculate pharmacy rating after deletion
        $pharmacy->calculateAverageRating();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully',
        ]);
    }
}
