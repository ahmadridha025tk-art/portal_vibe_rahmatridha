<?php

namespace App\Models;

use App\Support\HasMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
    use HasMediaUrl;

    public const KEY_SAMBUTAN = 'sambutan';
    public const KEY_VISI_MISI = 'visi-misi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'title',
        'content',
        'image_path',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->image_path);
    }
}
