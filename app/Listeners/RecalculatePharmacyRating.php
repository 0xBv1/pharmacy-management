<?php

namespace App\Listeners;

use App\Events\PharmacyReviewApproved;

class RecalculatePharmacyRating
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(PharmacyReviewApproved $event): void
    {
        $event->review->pharmacy->calculateAverageRating();
    }
}
