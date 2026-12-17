<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'filepath',
        'filetype',
        'size',
        'mime_type',
        'folder_name',
        'width',
        'height',
        'compressed_filepath',
        'webp_filepath',
    ];
}
