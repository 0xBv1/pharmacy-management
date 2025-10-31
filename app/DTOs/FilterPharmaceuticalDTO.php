<?php

namespace App\DTOs;

class FilterPharmaceuticalDTO
{
    public function __construct(
        public ?int $categoryId = null,
        public ?float $minPrice = null,
        public ?float $maxPrice = null,
        public ?bool $status = null,
        public string $orderBy = 'created_at',
        public string $orderDir = 'desc',
    ) {
    }

    /**
     * Create from request.
     *
     * @param \Illuminate\Http\Request $request
     * @return self
     */
    public static function fromRequest(\Illuminate\Http\Request $request): self
    {
        return new self(
            categoryId: $request->has('category_id') ? (int) $request->category_id : null,
            minPrice: $request->has('min_price') ? (float) $request->min_price : null,
            maxPrice: $request->has('max_price') ? (float) $request->max_price : null,
            status: $request->has('status') ? filter_var($request->status, FILTER_VALIDATE_BOOLEAN) : null,
            orderBy: $request->get('order_by', 'created_at'),
            orderDir: $request->get('order_dir', 'desc'),
        );
    }
}



