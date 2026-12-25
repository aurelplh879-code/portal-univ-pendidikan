<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasUniqueSlug;

    public const DEGREES = ['S1', 'S2', 'PPG'];

    protected $fillable = [
        'code', 'name', 'slug', 'degree', 'accreditation', 'faculty',
        'summary', 'description', 'image_path', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected function slugSourceColumn(): string
    {
        return 'name';
    }

    public function teachingMaterials(): HasMany
    {
        return $this->hasMany(TeachingMaterial::class);
    }
}
