<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'banner',
        'meta_title',
        'meta_description',
        'seo_keywords',
        'order_index',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_index' => 'integer',
    ];

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class)->orderBy('name');
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }

    // Every story listed in this category (primary or extra)
    public function allNews()
    {
        return $this->belongsToMany(News::class, 'category_news');
    }

    public function getDisplayNameAttribute(): string
    {
        return \App\Helpers\PortalLang::categoryName($this->slug, $this->name);
    }
}
