<?php

namespace App\Models;

use App\Models\Concerns\TranslatableModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmaceuticalCategory extends Model
{
    use HasFactory, TranslatableModel;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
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
}
