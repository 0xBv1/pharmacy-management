<?php

namespace App\DTOs;

class ReviewSubmissionDTO
{
    public function __construct(
        public string $name,
        public int $rate,
        public ?string $comment = null,
    ) {
    }

    /**
     * Create from validated request data.
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            rate: $data['rate'],
            comment: $data['comment'] ?? null,
        );
    }

    /**
     * Convert to array for model creation.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'rate' => $this->rate,
            'comment' => $this->comment,
        ];
    }
}



