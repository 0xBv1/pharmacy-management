<?php

namespace App\Services;

use App\Repositories\PharmacyRepository;
use App\Models\PharmacyReview;
use App\Events\PharmacyReviewApproved;

class ReviewService
{
    public function __construct(
        protected PharmacyRepository $pharmacyRepository
    ) {
    }

    /**
     * Submit a new review for a pharmacy.
     *
     * @param \App\Models\Pharmacy $pharmacy
     * @param array $data
     * @return PharmacyReview
     */
    public function submitReview(\App\Models\Pharmacy $pharmacy, array $data): PharmacyReview
    {
        // Only allow reviews for active pharmacies
        if (!$pharmacy->status) {
            throw new \Exception('Cannot submit review for inactive pharmacy');
        }

        // Create review (pending approval by default)
        return PharmacyReview::create([
            'pharmacy_id' => $pharmacy->id,
            'name' => $data['name'],
            'rate' => $data['rate'],
            'comment' => $data['comment'] ?? null,
            'status' => false, // Needs approval
        ]);
    }

    /**
     * Approve a review and recalculate pharmacy rating.
     *
     * @param PharmacyReview $review
     * @return PharmacyReview
     */
    public function approveReview(PharmacyReview $review): PharmacyReview
    {
        $review->update(['status' => true]);

        // Recalculate pharmacy rating
        $review->pharmacy->calculateAverageRating();

        // Fire event
        event(new PharmacyReviewApproved($review));

        return $review->fresh();
    }
}



