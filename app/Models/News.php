<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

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

    // Staff account that created the article; not shown in the public API
    protected $hidden = ['created_by'];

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

    // Scope for news that visitors can see: published, or scheduled with a publish date that has passed
    public function scopePublished($query)
    {
        return $query->where(function ($q) {
                         $q->where(fn ($published) => $published
                               ->where('status', 'published')
                               ->where(fn ($date) => $date->whereNull('publish_date')->orWhere('publish_date', '<=', now())))
                           ->orWhere(fn ($scheduled) => $scheduled
                               ->where('status', 'scheduled')
                               ->where('publish_date', '<=', now()));
                     })
                     ->where(function ($q) {
                         $q->whereNull('expiry_date')
                           ->orWhere('expiry_date', '>', now());
                     });
    }

    /** A scheduled article whose publish date has passed, so visitors can see it. */
    public function isScheduledAndLive(): bool
    {
        return $this->status === 'scheduled' && $this->publish_date?->isPast();
    }

    /** Seconds until the next article goes live, so that cached lists don't delay it. At most $max. */
    public static function secondsUntilNextLive(int $max): int
    {
        $next = static::whereIn('status', ['published', 'scheduled'])->where('publish_date', '>', now())->min('publish_date');

        return $next ? (int) max(1, min($max, ceil(now()->diffInSeconds($next)))) : $max;
    }

    /**
     * Scope to filter news by active locale with graceful fallback to all published news.
     */
    public function scopeLocalized($query, ?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale() ?: config('app.locale', 'hi');

        return $query->when(
            static::published()->where('language', $locale)->exists(),
            fn ($q) => $q->where('language', $locale)
        );
    }

    protected static function booted(): void
    {
        static::creating(function (News $news) {
            $news->created_by ??= Auth::id();
        });

        static::saved(function (News $news) {
            if ($news->category_id && !$news->categories()->whereKey($news->category_id)->exists()) {
                $news->categories()->attach($news->category_id);
            }
            if ($news->sub_category_id && !$news->subCategories()->whereKey($news->sub_category_id)->exists()) {
                $news->subCategories()->attach($news->sub_category_id);
            }
        });
    }

        // All categories this story appears in (primary one included)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_news');
    }

    // All divisions this story appears in
    public function subCategories()
    {
        return $this->belongsToMany(SubCategory::class, 'news_sub_category');
    }

    public function scopeInCategory($query, int $categoryId)
    {
        return $query->whereIn('news.id', function ($q) use ($categoryId) {
            $q->select('news_id')->from('category_news')->where('category_id', $categoryId);
        });
    }

    public function scopeInSubCategory($query, int $subCategoryId)
    {
        return $query->whereIn('news.id', function ($q) use ($subCategoryId) {
            $q->select('news_id')->from('news_sub_category')->where('sub_category_id', $subCategoryId);
        });
    }

    /**
     * Save the full category/division list. The primary category is always included.
     * The old JSON columns are kept in step so nothing that still reads them breaks.
     */
    public function syncTaxonomy(array $categoryIds, array $subCategoryIds = []): void
    {
        $categoryIds = array_values(array_unique(array_map('intval', array_filter(array_merge([$this->category_id], $categoryIds)))));
        $subCategoryIds = array_values(array_unique(array_map('intval', array_filter($subCategoryIds))));

        $this->categories()->sync($categoryIds);
        $this->subCategories()->sync($subCategoryIds);

        $this->forceFill([
            'category_ids' => $categoryIds,
            'sub_category_ids' => $subCategoryIds,
        ])->saveQuietly();
    }
}
