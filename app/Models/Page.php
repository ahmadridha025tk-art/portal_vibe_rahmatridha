<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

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
}
