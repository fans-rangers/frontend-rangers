<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadResource extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'badge_label',
        'format_meta',
        'file_size',
        'icon',
        'description',
        'cover_url',
        'download_url',
        'downloads_count',
    ];
}
