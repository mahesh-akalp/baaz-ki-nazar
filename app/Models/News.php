<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'short_description',
        'full_content',
        'slug',
        'category_id',
        'sub_category_id',
        'author_id',
        'reporter_id',
        'category_ids',
        'sub_category_ids',
        'author_ids',
        'featured_image',
        'thumbnail',
        'gallery_images',
        'video_url',
        'youtube_embed_code',
        'news_source',
        'publish_date',
        'expiry_date',
        'location',
        'district',
        'state',
        'country',
        'language',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'schema_markup',
        'og_tags',
        'twitter_tags',
        'status',
        'is_featured',
        'is_breaking',
        'is_trending',
        'is_exclusive',
        'view_count',
        'share_count',
        'ai_summary',
        'is_fact_check',
        'fact_claim',
        'fact_verdict',
        'fact_sources',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'schema_markup' => 'array',
        'og_tags' => 'array',
        'twitter_tags' => 'array',
        'category_ids' => 'array',
        'sub_category_ids' => 'array',
        'author_ids' => 'array',
        'fact_sources' => 'array',
        'publish_date' => 'datetime',
        'expiry_date' => 'datetime',
        'is_featured' => 'boolean',
        'is_breaking' => 'boolean',
        'is_trending' => 'boolean',
        'is_exclusive' => 'boolean',
        'is_fact_check' => 'boolean',
        'view_count' => 'integer',
        'share_count' => 'integer',
    ];

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function reporter()
    {
        return $this->belongsTo(Reporter::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'news_tags');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Scope for active/published news
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where(function ($q) {
                         $q->whereNull('publish_date')
                           ->orWhere('publish_date', '<=', now());
                     })
                     ->where(function ($q) {
                         $q->whereNull('expiry_date')
                           ->orWhere('expiry_date', '>', now());
                     });
    }

    /**
     * Scope to filter news by active locale with graceful fallback to all published news.
     */
    public function scopeLocalized($query, ?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale() ?: config('app.locale', 'hi');

        return $query->when(
            static::where('status', 'published')->where('language', $locale)->exists(),
            fn ($q) => $q->where('language', $locale)
        );
    }
}
