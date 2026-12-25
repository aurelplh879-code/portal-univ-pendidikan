<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingMaterial extends Model
{
    use HasUniqueSlug;

    public const MATERIAL_TYPES = ['rps', 'modul_ajar', 'bahan_tayang', 'lkpd', 'evaluasi'];

    public const SEMESTERS = ['ganjil', 'genap'];

    public const STATUSES = ['draft', 'published'];

    public const TYPE_LABELS = [
        'rps' => 'RPS',
        'modul_ajar' => 'Modul Ajar',
        'bahan_tayang' => 'Bahan Tayang',
        'lkpd' => 'LKPD',
        'evaluasi' => 'Instrumen Evaluasi',
    ];

    protected $fillable = [
        'study_program_id', 'user_id', 'title', 'slug', 'course_name', 'course_code',
        'author_name', 'material_type', 'academic_year', 'semester', 'description',
        'file_path', 'file_name', 'file_mime', 'file_size', 'download_count',
        'status', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'file_size' => 'integer',
            'download_count' => 'integer',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->material_type] ?? $this->material_type;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
}
