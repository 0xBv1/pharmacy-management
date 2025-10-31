<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'image',
        'banner',
        'address',
        'rate',
        'phone_number',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rate' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    /**
     * Get the cities that belong to this pharmacy.
     */
    public function cities(): BelongsToMany
    {
        return $this->belongsToMany(City::class, 'pharmacy_city');
    }

    /**
     * Get all reviews for this pharmacy.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(PharmacyReview::class);
    }

    /**
     * Get approved reviews for this pharmacy.
     */
    public function approvedReviews(): HasMany
    {
        return $this->hasMany(PharmacyReview::class)->where('status', true);
    }

    /**
     * Calculate and update the average rating from approved reviews.
     */
    public function calculateAverageRating(): void
    {
        $averageRating = $this->approvedReviews()->avg('rate') ?? 0.00;
        $this->update(['rate' => round($averageRating, 2)]);
    }

    /**
     * Scope a query to filter by cities.
     */
    public function scopeByCities($query, array $cityIds)
    {
        return $query->whereHas('cities', function ($q) use ($cityIds) {
            $q->whereIn('cities.id', $cityIds);
        });
    }

    /**
     * Scope a query to filter by minimum rating.
     */
    public function scopeMinRating($query, float $minRating)
    {
        return $query->where('rate', '>=', $minRating);
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, bool $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to search by name or address.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('address', 'LIKE', "%{$search}%");
        });
    }
}
