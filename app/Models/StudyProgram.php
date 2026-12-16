<?php

namespace App\Models;

use App\Support\HasMediaUrl;
use App\Support\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasFactory;
    use HasUniqueSlug;
    use HasMediaUrl;

    protected string $slugSourceField = 'name';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'level',
        'description',
        'image_path',
        'accreditation',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->image_path);
    }
}
