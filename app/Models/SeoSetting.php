<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_type',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'additional_tags',
    ];

    protected $casts = [
        'additional_tags' => 'array',
    ];
}
