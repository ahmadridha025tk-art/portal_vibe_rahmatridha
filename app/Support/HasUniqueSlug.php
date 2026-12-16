<?php

namespace App\Support;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model): void {
            $sourceField = $model->slugSourceField();
            $source = (string) ($model->{$sourceField} ?? '');

            if (blank($model->slug)) {
                $model->slug = static::makeUniqueSlug($source !== '' ? $source : Str::random(8), $model->getKey());
                return;
            }

            // If slug was manually changed, ensure it is unique.
            if ($model->isDirty('slug')) {
                $model->slug = static::makeUniqueSlug((string) $model->slug, $model->getKey());
            }
        });
    }

    public function slugSourceField(): string
    {
        return property_exists($this, 'slugSourceField') ? $this->slugSourceField : 'title';
    }

    public static function makeUniqueSlug(string $value, $ignoreId = null): string
    {
        $base = Str::slug($value);
        $base = $base !== '' ? $base : Str::lower(Str::random(8));
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
