<?php

namespace App\Models;

use App\Models\Concerns\TranslatableModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    use HasFactory, TranslatableModel;

    protected $fillable = [
        'blog_category_id',
        'image',
        'banner',
        'title',
        'description',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'blog_category_id' => 'integer',
            'status' => 'boolean',
            'title' => 'array',
            'description' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public $translatable = [
        'title',
        'description',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('blog_category_id', $categoryId);
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, bool $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to search in translatable fields.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->whereRaw("JSON_EXTRACT(title, '$.ar') LIKE ?", ["%{$search}%"])
              ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%{$search}%"])
              ->orWhereRaw("JSON_EXTRACT(description, '$.ar') LIKE ?", ["%{$search}%"])
              ->orWhereRaw("JSON_EXTRACT(description, '$.en') LIKE ?", ["%{$search}%"]);
        });
    }
}
