<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasUniqueSlug;

    public const CATEGORIES = ['laboratorium', 'perpustakaan', 'ruang_kelas', 'olahraga', 'umum'];

    public const CATEGORY_LABELS = [
        'laboratorium' => 'Laboratorium',
        'perpustakaan' => 'Perpustakaan',
        'ruang_kelas' => 'Ruang Kelas',
        'olahraga' => 'Olahraga',
        'umum' => 'Umum',
    ];

    protected $fillable = [
        'name', 'slug', 'category', 'location', 'capacity',
        'description', 'image_path', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    protected function slugSourceColumn(): string
    {
        return 'name';
    }
}
