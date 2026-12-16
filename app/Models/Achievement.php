<?php

namespace App\Models;

use App\Support\HasMediaUrl;
use App\Support\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    use HasFactory;
    use HasUniqueSlug;
    use HasMediaUrl;

    public const TYPE_PRESTASI = 'prestasi';
    public const TYPE_KARYA = 'karya';

    protected string $slugSourceField = 'title';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'study_program_id',
        'title',
        'slug',
        'student_name',
        'type',
        'level',
        'year',
        'description',
        'image_path',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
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
