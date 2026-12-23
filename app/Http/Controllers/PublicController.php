<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\Author;
use App\Models\Comment;
use App\Models\Advertisement;
use App\Models\Menu;
use App\Models\Page;
use App\Models\SeoSetting;
use App\Models\Analytic;
use App\Models\CricketMatch;
use App\Models\ElectionResult;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /**
     * Get Homepage data aggregated.
     */
    public function getHomepage(Request $request)
    {
        $lang = $request->get('lang', config('app.locale', 'hi'));
        
        // Cache homepage data for 5 minutes, or until the next article goes live (invalidated when news updates)
        $data = Cache::remember("homepage_{$lang}", News::secondsUntilNextLive(300), function() use ($lang) {
            // Lists don't need the article body. Leaving it out keeps the cached data under MySQL's
            // max_allowed_packet; the full text comes from /news/detail/{slug}.
            $listColumns = array_values(array_diff(Schema::getColumnListing('news'), ['full_content']));
            $baseQuery = News::published()->select($listColumns)->where('language', $lang)->with(['category', 'author', 'reporter']);
            
            // 1. Breaking News
            $breakingNews = (clone $baseQuery)->where('is_breaking', true)->orderBy('publish_date', 'desc')->take(5)->get();

            // 2. Top Headlines
            $topHeadlines = (clone $baseQuery)->where('is_featured', true)->orderBy('publish_date', 'desc')->take(6)->get();

            // 3. Latest News
            $latestNews = (clone $baseQuery)->orderBy('publish_date', 'desc')->take(10)->get();

            // 4. Trending News
            $trendingNews = (clone $baseQuery)->where('is_trending', true)->orderBy('view_count', 'desc')->take(5)->get();

            // 5. Most Read News
            $mostReadNews = (clone $baseQuery)->orderBy('view_count', 'desc')->take(5)->get();

            // 6. Featured Stories
            $featuredStories = (clone $baseQuery)->where('is_exclusive', true)->orderBy('publish_date', 'desc')->take(4)->get();

            // 7. Editor Picks
            $editorPicks = (clone $baseQuery)->where('is_featured', true)->orderBy('id', 'desc')->take(4)->get();

            // Category specific blocks
            $categories = Category::where('is_active', true)->orderBy('order_index')->get();
            $categoryBlocks = [];
            foreach ($categories as $cat) {
                $newsList = (clone $baseQuery)->inCategory($cat->id)
                                              ->orderBy('publish_date', 'desc')
                                              ->take(4)
                                              ->get();
                if ($newsList->isNotEmpty()) {
                    $categoryBlocks[] = [
                        'category' => $cat,
                        'news' => $newsList
                    ];
                }
            }

            // Photo Gallery & Video Gallery
            // (We will pull from news where gallery_images or video_url are populated)
            $photoGallery = News::published()
                ->where('language', $lang)
                ->whereNotNull('gallery_images')
                ->orderBy('publish_date', 'desc')
                ->take(6)
                ->get(['id', 'title', 'slug', 'gallery_images', 'featured_image']);

            $videoGallery = News::published()
                ->where('language', $lang)
                ->where(function($q) {
                    $q->whereNotNull('video_url')->orWhereNotNull('youtube_embed_code');
                })
                ->orderBy('publish_date', 'desc')
                ->take(4)
                ->get(['id', 'title', 'slug', 'video_url', 'youtube_embed_code', 'featured_image']);

            // Live Updates & Election / E-Paper (Mock values for widgets)
            $liveUpdates = [
                ['id' => 1, 'title' => 'Live: Stock market starts morning session in green.', 'time' => now()->subMinutes(15)->toIso8601String()],
                ['id' => 2, 'title' => 'Live: PM arrives at the international climate summit.', 'time' => now()->subMinutes(45)->toIso8601String()],
                ['id' => 3, 'title' => 'Live: Traffic updates for highway NH-8.', 'time' => now()->subHours(2)->toIso8601String()],
            ];

            $cricketMatches = CricketMatch::orderBy('id', 'desc')->get();
            $electionResults = ElectionResult::orderBy('seats_won', 'desc')->get();

            // Cache plain arrays: serialized models are several times larger.
            return json_decode(json_encode([
                'breakingNews' => $breakingNews,
                'topHeadlines' => $topHeadlines,
                'latestNews' => $latestNews,
                'trendingNews' => $trendingNews,
                'mostReadNews' => $mostReadNews,
                'featuredStories' => $featuredStories,
                'editorPicks' => $editorPicks,
                'categoryBlocks' => $categoryBlocks,
                'photoGallery' => $photoGallery,
                'videoGallery' => $videoGallery,
                'liveUpdates' => $liveUpdates,
                'cricketMatches' => $cricketMatches,
                'electionResults' => $electionResults,
                'seo' => SeoSetting::where('page_type', 'homepage')->first()
            ]), true);
        });

        return response()->json($data);
    }

    /**
     * Get specific news article detail.
     */
    public function getNewsDetail(Request $request, $slug)
    {
        $news = News::published()->where('slug', $slug)->with(['category', 'subCategory', 'categories', 'subCategories', 'author', 'reporter', 'tags'])->firstOrFail();
        
        // Increment view count asynchronously/safely
        $news->increment('view_count');

        // Fetch approved comments
        $comments = Comment::where('news_id', $news->id)
            ->where('status', 'approved')
            ->whereNull('parent_id')
            ->with('replies')
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch related news (same category, same language, different id)
        $catIds = $news->categories->pluck('id')->all() ?: [$news->category_id];

        $relatedNews = News::published()
            ->whereIn('news.id', function ($q) use ($catIds) {
                $q->select('news_id')->from('category_news')->whereIn('category_id', $catIds);
            })
            ->where('id', '!=', $news->id)
            ->where('language', $news->language)
            ->orderBy('publish_date', 'desc')
            ->take(4)
            ->get();

        // If not enough in the same category, fill with latest stories in the same language
        if ($relatedNews->count() < 4) {
            $existingIds = $relatedNews->pluck('id')->push($news->id)->toArray();
            $fallbackNews = News::published()
                ->where('language', $news->language)
                ->whereNotIn('id', $existingIds)
                ->orderBy('publish_date', 'desc')
                ->take(4 - $relatedNews->count())
                ->get();
            $relatedNews = $relatedNews->concat($fallbackNews);
        }

        // Log custom simple analytic click
        try {
            Analytic::create([
                'news_id' => $news->id,
                'page_url' => '/news/' . $slug,
                'visitor_ip' => $request->ip(),
                'referrer' => $request->header('referer'),
                'user_agent' => $request->header('user-agent'),
            ]);
        } catch (\Exception $e) {
            // Silence log errors so user flow is unaffected
        }

        return response()->json([
            'news' => $news,
            'comments' => $comments,
            'relatedNews' => $relatedNews
        ]);
    }

    /**
     * Get category-wise news list.
     */
    public function getCategoryNews(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $query = News::published()
            ->inCategory($category->id)
            ->where('language', $request->get('lang', config('app.locale', 'hi')))
            ->with(['author', 'reporter', 'category'])
            ->orderBy('publish_date', 'desc');

        if ($request->has('sub_category')) {
            $subCat = SubCategory::where('slug', $request->sub_category)->first();
            if ($subCat) {
                $query->inSubCategory($subCat->id);
            }
        }

        return response()->json([
            'category' => $category,
            'news' => $query->paginate(12)
        ]);
    }

    /**
     * Search and Autocomplete.
     */
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $lang = $request->get('lang', config('app.locale', 'hi'));

        if (strlen($q) < 2) {
            return response()->json(['news' => []]);
        }

        // Instant Autocomplete suggestions if request asks for it
        if ($request->has('suggest')) {
            $suggestions = News::published()
                ->where('language', $lang)
                ->where('title', 'like', "%{$q}%")
                ->take(5)
                ->get(['id', 'title', 'slug', 'featured_image']);
            return response()->json($suggestions);
        }

        // Full advanced search query with filters
        $query = News::published()->where('language', $lang)->with(['category', 'author']);

        $query->where(function($sub) use ($q) {
            $sub->where('title', 'like', "%{$q}%")
                ->orWhere('subtitle', 'like', "%{$q}%")
                ->orWhere('short_description', 'like', "%{$q}%")
                ->orWhere('full_content', 'like', "%{$q}%");
        });

        if ($request->has('category_id')) {
            $query->inCategory((int) $request->category_id);
        }
        if ($request->has('author_id')) {
            $query->where('author_id', $request->author_id);
        }
        if ($request->has('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }
        if ($request->has('date')) {
            $query->whereDate('publish_date', $request->date);
        }

        return response()->json($query->paginate(12));
    }

    /**
     * Post a comment (User or Guest).
     */
    public function postComment(Request $request, $newsId)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
            'name' => 'required_without:user_id|nullable|string|max:255',
            'email' => 'required_without:user_id|nullable|email|max:255',
            'parent_id' => 'nullable|integer|exists:comments,id'
        ]);

        $userId = null;
        $name = $request->name;
        $email = $request->email;

        // If authenticated
        if (auth('sanctum')->check()) {
            $user = auth('sanctum')->user();
            $userId = $user->id;
            $name = $user->name;
            $email = $user->email;
        }

        $status = 'approved';

        $comment = Comment::create([
            'news_id' => $newsId,
            'user_id' => $userId,
            'name' => $name,
            'email' => $email,
            'comment' => htmlspecialchars($request->comment),
            'status' => $status,
            'ip_address' => $request->ip(),
            'parent_id' => $request->parent_id
        ]);

        return response()->json([
            'message' => 'Comment posted successfully.',
            'comment' => $comment
        ], 201);
    }

    /**
     * Get active Ads by Placement Position.
     */
    public function getAds()
    {
        $ads = Advertisement::active()->get();
        return response()->json($ads->groupBy('position'));
    }

    /**
     * Get dynamic Menus.
     */
    public function getMenus()
    {
        $menus = Menu::all()->keyBy('name');
        return response()->json($menus);
    }

    /**
     * Get Static Page content.
     */
    public function getPage($slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return response()->json($page);
    }

    /**
     * Get Multilingual Dictionary Translations.
     */
    public function getLanguages()
    {
        // Serve UI translations for the frontend to localise
        return response()->json([
            'en' => [
                'nav_home' => 'Home', 'nav_breaking' => 'Breaking News', 'nav_trending' => 'Trending',
                'nav_epaper' => 'E-Paper', 'search_placeholder' => 'Search news...', 'comments_title' => 'Comments',
                'comments_post' => 'Post Comment', 'latest_stories' => 'Latest Stories', 'featured' => 'Featured'
            ],
            'hi' => [
                'nav_home' => 'मुख्य पृष्ठ', 'nav_breaking' => 'ताज़ा खबर', 'nav_trending' => 'ट्रेंडिंग',
                'nav_epaper' => 'ई-पेपर', 'search_placeholder' => 'खबरें खोजें...', 'comments_title' => 'टिप्पणियां',
                'comments_post' => 'टिप्पणी करें', 'latest_stories' => 'नवीनतम समाचार', 'featured' => 'विशेष'
            ]
        ]);
    }

    /**
     * Get specific author profile and their articles.
     */
    public function getAuthorProfile($id)
    {
        $author = Author::findOrFail($id);
        $news = News::published()
            ->where('author_id', $id)
            ->with('category')
            ->orderBy('publish_date', 'desc')
            ->paginate(12);

        return response()->json([
            'author' => $author,
            'news' => $news
        ]);
    }

    /**
     * Generate XML Sitemap.
     */
    public function getSitemap()
    {
        $news = News::published()->orderBy('publish_date', 'desc')->get();
        $categories = Category::where('is_active', true)->get();
        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
        $xml .= ' xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"';
        $xml .= ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        $xml .= '<url><loc>' . $baseUrl . '/</loc><changefreq>always</changefreq><priority>1.0</priority></url>';
        $xml .= '<url><loc>' . $baseUrl . '/videos</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';

        foreach ($categories as $cat) {
            $xml .= '<url>';
            $xml .= '<loc>' . $baseUrl . '/category/' . htmlspecialchars($cat->slug) . '</loc>';
            $xml .= '<changefreq>daily</changefreq><priority>0.8</priority>';
            $xml .= '</url>';
        }

        foreach ($news as $item) {
            $isVideo = !empty($item->video_url) || !empty($item->youtube_embed_code);
            $priority = $item->is_breaking ? '0.9' : ($isVideo ? '0.8' : '0.6');

            $xml .= '<url>';
            $xml .= '<loc>' . $baseUrl . '/news/' . htmlspecialchars($item->slug) . '</loc>';
            $xml .= '<lastmod>' . $item->updated_at->toAtomString() . '</lastmod>';
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>' . $priority . '</priority>';

            if ($item->publish_date && $item->publish_date->diffInDays(now()) <= 2) {
                $xml .= '<news:news>';
                $xml .= '<news:publication><news:name>Baaz ki Nazar</news:name><news:language>' . htmlspecialchars($item->language ?? config('app.locale', 'hi')) . '</news:language></news:publication>';
                $xml .= '<news:publication_date>' . $item->publish_date->toAtomString() . '</news:publication_date>';
                $xml .= '<news:title>' . htmlspecialchars($item->title) . '</news:title>';
                if ($item->meta_keywords) {
                    $xml .= '<news:keywords>' . htmlspecialchars($item->meta_keywords) . '</news:keywords>';
                }
                $xml .= '</news:news>';
            }

            if (!empty($item->featured_image)) {
                $xml .= '<image:image><image:loc>' . htmlspecialchars($item->featured_image) . '</image:loc><image:title>' . htmlspecialchars($item->title) . '</image:title></image:image>';
            }

            $xml .= '</url>';
        }

        $xml .= '</urlset>';
        return response($xml)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate Robots.txt file content.
     */
    public function getRobotsTxt()
    {
        $content = "User-agent: *\n";
        $content .= "Disallow: /api/v1/admin/\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Allow: /\n\n";
        $content .= 'Sitemap: ' . rtrim(config('app.url'), '/') . "/api/v1/sitemap.xml\n";

        return response($content)->header('Content-Type', 'text/plain');
    }

    /**
     * Get all video news (articles with video_url or youtube_embed_code).
     */
    public function getVideoNews(Request $request)
    {
        $lang = $request->get('lang', config('app.locale', 'hi'));
        $perPage = $request->get('per_page', 12);

        $videos = News::published()
            ->where('language', $lang)
            ->where(function ($q) {
                $q->whereNotNull('video_url')
                  ->where('video_url', '!=', '')
                  ->orWhere(function($q2) {
                      $q2->whereNotNull('youtube_embed_code')
                         ->where('youtube_embed_code', '!=', '');
                  });
            })
            ->with(['category', 'author'])
            ->orderBy('publish_date', 'desc')
            ->paginate($perPage);

        return response()->json($videos);
    }

    /**
     * Increment share count.
     */
    public function shareNews(Request $request, $id)
    {
        $news = News::published()->findOrFail($id);
        $news->increment('share_count');

        return response()->json([
            'success' => true,
            'share_count' => $news->share_count
        ]);
    }

    /**
     * Toggle bookmark for sanctum user.
     */
    public function toggleBookmark(Request $request, $id)
    {
        $news = News::published()->findOrFail($id);
        $user = $request->user();

        $bookmark = \App\Models\Bookmark::where('user_id', $user->id)
            ->where('news_id', $news->id)
            ->first();

        if ($bookmark) {
            $bookmark->delete();
            $bookmarked = false;
            $message = 'Article removed from bookmarks.';
        } else {
            \App\Models\Bookmark::create([
                'user_id' => $user->id,
                'news_id' => $news->id,
            ]);
            $bookmarked = true;
            $message = 'Article bookmarked.';
        }

        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked,
            'message' => $message,
        ]);
    }

    /**
     * Get user bookmarks.
     */
    public function getUserBookmarks(Request $request)
    {
        $user = $request->user();
        $bookmarks = News::published()->whereHas('bookmarks', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['category', 'author'])->paginate(12);

        return response()->json($bookmarks);
    }

    /**
     * Get real-time breaking news.
     */
    public function getBreakingNews(Request $request)
    {
        $lang = $request->get('lang', config('app.locale', 'hi'));
        $breaking = News::published()
            ->where('language', $lang)
            ->where('is_breaking', true)
            ->latest('publish_date')
            ->take(10)
            ->get(['id', 'title', 'slug', 'publish_date', 'short_description']);

        return response()->json([
            'count' => $breaking->count(),
            'news' => $breaking
        ]);
    }

    /**
     * Get Fact Checks.
     */
    public function getFactChecks(Request $request)
    {
        $lang = $request->get('lang', config('app.locale', 'hi'));
        $factChecks = News::published()
            ->where('language', $lang)
            ->where('is_fact_check', true)
            ->with(['category', 'author'])
            ->latest('publish_date')
            ->paginate(12);

        return response()->json($factChecks);
    }

    /**
     * Get Election Standings.
     */
    public function getElections(Request $request)
    {
        $results = ElectionResult::orderByDesc('seats_won')->get();
        return response()->json($results);
    }

    /**
     * Get Sports & Live Cricket Matches.
     */
    public function getSports(Request $request)
    {
        $matches = CricketMatch::latest()->get();
        $sportsNews = News::published()
            ->where(function ($q) {
                $q->whereHas('category', function ($sub) {
                    $sub->where('slug', 'like', '%sport%')
                        ->orWhere('slug', 'like', '%cricket%');
                })->orWhere('title', 'like', '%cricket%')
                  ->orWhere('title', 'like', '%match%')
                  ->orWhere('title', 'like', '%score%')
                  ->orWhere('title', 'like', '%ipl%');
            })
            ->with(['category', 'author'])
            ->latest('publish_date')
            ->paginate(12);

        return response()->json([
            'matches' => $matches,
            'news' => $sportsNews
        ]);
    }
}
