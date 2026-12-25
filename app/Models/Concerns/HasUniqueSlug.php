<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (self $model): void {
            $source = $model->slugSourceColumn();
            $sourceChanged = $model->isDirty($source);

            if (blank($model->slug) || ($sourceChanged && ! $model->isDirty('slug'))) {
                $model->slug = $model->uniqueSlug((string) $model->{$source}, $model->getKey());
            } else {
                $model->slug = $model->uniqueSlug((string) $model->slug, $model->getKey());
            }
        });
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    public function uniqueSlug(string $text, mixed $ignoreId = null): string
    {
        $base = Str::slug($text) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
