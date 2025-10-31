<?php

namespace App\Models;

use App\Models\Concerns\TranslatableModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pharmaceutical extends Model
{
    use HasFactory, TranslatableModel;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pharmaceutical_category_id',
        'price',
        'status',
        'image',
        'name',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pharmaceutical_category_id' => 'integer',
            'price' => 'decimal:2',
            'status' => 'boolean',
            'name' => 'array',
            'description' => 'array',
        ];
    }

    /**
     * The translatable attributes.
     *
     * @var array<string>
     */
    public $translatable = [
        'name',
        'description',
    ];

    /**
     * Get the category that owns the pharmaceutical.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PharmaceuticalCategory::class, 'pharmaceutical_category_id');
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('pharmaceutical_category_id', $categoryId);
    }

    /**
     * Scope a query to filter by price range.
     */
    public function scopePriceRange($query, ?float $minPrice = null, ?float $maxPrice = null)
    {
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
        return $query;
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, bool $status)
    {
        return $query->where('status', $status);
    }
}
