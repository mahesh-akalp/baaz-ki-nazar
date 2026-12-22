<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CricketMatch;
use App\Models\ElectionResult;
use App\Models\News;
use App\Models\Author;
use App\Models\Comment;
use App\Models\Page;
use App\Models\Bookmark;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PortalController extends Controller
{
    private function resolveLocale(Request $request): string
    {
        $requestedLocale = $request->query('lang');
        $cookieLocale = $request->cookie('app_locale');

        if ($requestedLocale && in_array($requestedLocale, ['en', 'hi', 'gu'], true)) {
            session([
                'app_locale' => $requestedLocale,
                'portal_lang' => $requestedLocale,
            ]);
            $language = $requestedLocale;
        } else {
            $sessionLocale = session('app_locale', session('portal_lang'));
            $language = $sessionLocale ?: ($cookieLocale ?: config('app.locale', 'hi'));
        }

        if (!in_array($language, ['en', 'hi', 'gu'], true)) {
            $language = config('app.locale', 'hi');
        }

        app()->setLocale($language);
        view()->share('currentLocale', $language);
        view()->share('currentLang', $language);
        view()->share('language', $language);
        return $language;
    }

    public function home(Request $request)
    {
        $language = $this->resolveLocale($request);

        // Previously used to filter news based on the selected language.
        // Currently disabled because language selection should only
        // translate menus and section headings, not filter news content.

        // $hasLanguageArticles = News::where('status', 'published')
        //     ->where('language', $language)->exists();

        // $published = fn () => News::published()
        //     ->when($hasLanguageArticles, fn ($q) => $q->where('language', $language))
        //     ->with(['category', 'author']);

        // Fetch published news across all languages.
        $published = fn () => News::published()
            ->with(['category', 'author']);

        $breakingNews = $published()->where('is_breaking', true)
            ->latest('publish_date')->take(6)->get();
        if ($breakingNews->isEmpty()) {
            $breakingNews = $published()->latest('publish_date')->take(6)->get();
        }

        $featuredNews = $published()->where('is_featured', true)
            ->latest('publish_date')->take(6)->get();
        if ($featuredNews->isEmpty()) {
            $featuredNews = $published()->latest('publish_date')->take(6)->get();
        }

        $latestNews = $published()->latest('publish_date')->take(12)->get();
        $trendingNews = $published()->where('is_trending', true)
            ->orderByDesc('view_count')->take(6)->get();
        if ($trendingNews->count() < 4) {
            $trendingNews = $published()->orderByDesc('view_count')->take(6)->get();
        }

        $categories = Category::where('is_active', true)
            ->orderBy('order_index')->get();

        // Category sections show every story filed under the category, in any language
        $categoryBlocks = $categories->map(function (Category $category) {
            return [
                'category' => $category,
                'news' => News::published()
                    ->inCategory($category->id)
                    ->with('category')
                    ->latest('publish_date')
                    ->take(4)
                    ->get(),
            ];
        })->filter(fn (array $block) => $block['news']->isNotEmpty());

        $electionArticle = $published()
            ->where(function ($q) {
                $q->whereHas('categories', fn ($cat) => $cat->whereIn('slug', ['politics', 'elections', 'national-news']))
                  ->orWhere('title', 'like', '%election%')
                  ->orWhere('title', 'like', '%चुनाव%')
                  ->orWhere('title', 'like', '%ચૂંટણી%')
                  ->orWhere('title', 'like', '%conduct%');
            })
            ->latest('publish_date')
            ->first() ?? $latestNews->first();

        $sportsArticle = $published()
            ->where(function ($q) {
                $q->whereHas('categories', fn ($cat) => $cat->whereIn('slug', ['sports', 'cricket', 'games']))
                  ->orWhere('title', 'like', '%cricket%')
                  ->orWhere('title', 'like', '%क्रिकेट%')
                  ->orWhere('title', 'like', '%ક્રિકેટ%')
                  ->orWhere('title', 'like', '%match%');
            })
            ->latest('publish_date')
            ->first() ?? $latestNews->skip(1)->first();

        $trendingLeadArticle = $trendingNews->first();
        $trendingList = $trendingNews->skip(1)->take(5);
        if ($trendingList->isEmpty()) {
            $trendingList = $trendingNews;
        }

        $headlinesLeadArticle = $latestNews->skip(2)->first() ?? $latestNews->first();
        $headlinesList = $latestNews->skip(3)->take(5);
        if ($headlinesList->isEmpty()) {
            $headlinesList = $latestNews->take(5);
        }

        return view('portal.home', [
            'language' => $language,
            'categories' => $categories,
            'breakingNews' => $breakingNews,
            'heroNews' => $featuredNews->first() ?? $latestNews->first(),
            'sideHeadlines' => $featuredNews->skip(1)->take(4),
            'latestNews' => $latestNews,
            'trendingNews' => $trendingNews,
            'trendingLeadArticle' => $trendingLeadArticle,
            'trendingList' => $trendingList,
            'headlinesLeadArticle' => $headlinesLeadArticle,
            'headlinesList' => $headlinesList,
            'categoryBlocks' => $categoryBlocks,
            'cricketMatches' => CricketMatch::latest()->take(3)->get(),
            'electionResults' => ElectionResult::orderByDesc('seats_won')->take(6)->get(),
            'electionArticle' => $electionArticle,
            'sportsArticle' => $sportsArticle,
        ]);
    }

    public function news(Request $request, string $slug)
    {
        $language = $this->resolveLocale($request);
        $news = News::published()->where('slug', $slug)
            ->with(['category', 'subCategory', 'categories', 'subCategories', 'author', 'reporter', 'tags'])
            ->firstOrFail();
        $news->increment('view_count');

        $catIds = $news->categories->pluck('id')->all() ?: [$news->category_id];

        $relatedNews = News::published()
            ->whereIn('news.id', function ($q) use ($catIds) {
                $q->select('news_id')->from('category_news')->whereIn('category_id', $catIds);
            })
            ->where('news.id', '!=', $news->id)
            ->with('category')
            ->latest('publish_date')
            ->take(4)
            ->get();

        if ($relatedNews->count() < 4) {
            $exclude = $relatedNews->pluck('id')->push($news->id)->all();
            $relatedNews = $relatedNews->concat(
                News::published()
                    ->whereNotIn('news.id', $exclude)
                    ->with('category')
                    ->latest('publish_date')
                    ->take(4 - $relatedNews->count())
                    ->get()
            );
        }

        return view('portal.news', [
            'news' => $news,
            'language' => $language,
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
            'comments' => Comment::where('news_id', $news->id)->where('status', 'approved')
                ->whereNull('parent_id')->with('replies')->latest()->get(),
            'relatedNews' => $relatedNews,
        ]);
    }

    public function category(Request $request, string $slug)
    {
        $language = $this->resolveLocale($request);
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Optional division filter: ?sub=madhya-pradesh-bhopal
        $subCategory = null;
        if ($request->filled('sub')) {
            $subCategory = \App\Models\SubCategory::where('category_id', $category->id)
                ->where('slug', $request->query('sub'))
                ->where('is_active', true)
                ->firstOrFail();
        }

        // Every story filed under this category (primary or extra), in any language
        $news = News::published()
            ->inCategory($category->id)
            ->when($subCategory, fn ($q) => $q->inSubCategory($subCategory->id))
            ->with(['category', 'author'])
            ->latest('publish_date')
            ->paginate(12)
            ->withQueryString();

        return view('portal.category', [
            'category' => $category,
            'subCategory' => $subCategory,
            'news' => $news,
            'language' => $language,
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function search(Request $request)
    {
        $language = $this->resolveLocale($request);
        $term = trim((string) $request->query('q', ''));

        $news = News::published()->with('category')
            ->when(strlen($term) >= 2, function ($query) use ($term) {
                $query->where(function ($search) use ($term) {
                    $search->where('title', 'like', "%{$term}%")
                        ->orWhere('subtitle', 'like', "%{$term}%")
                        ->orWhere('short_description', 'like', "%{$term}%")
                        ->orWhereHas('categories', fn ($c) => $c->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('subCategories', fn ($s) => $s->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('tags', fn ($t) => $t->where('name', 'like', "%{$term}%"));
                });
            })
            ->when(strlen($term) < 2, fn ($query) => $query->whereRaw('1 = 0'))
            ->latest('publish_date')->paginate(12)->withQueryString();

        return view('portal.search', [
            'term' => $term,
            'news' => $news,
            'language' => $language,
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function author(int $id)
    {
        $author = Author::findOrFail($id);
        return view('portal.author', [
            'author' => $author,
            'news' => News::published()->where('author_id', $id)->with('category')
                ->latest('publish_date')->paginate(12),
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function page(string $slug)
    {
        return view('portal.page', [
            'page' => Page::where('slug', $slug)->where('is_active', true)->firstOrFail(),
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function videos(Request $request)
    {
        $language = $this->resolveLocale($request);

        $videoBaseQuery = fn () => News::published()->where(function ($query) {
            $query->whereNotNull('video_url')->where('video_url', '!=', '')
                ->orWhere(fn ($video) => $video->whereNotNull('youtube_embed_code')->where('youtube_embed_code', '!=', ''));
        });

        $hasVideoLang = $videoBaseQuery()->where('language', $language)->exists();

        return view('portal.videos', [
            'language' => $language,
            'news' => $videoBaseQuery()
                ->when($hasVideoLang, fn ($q) => $q->where('language', $language))
                ->with('category')->latest('publish_date')->paginate(12),
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function elections(Request $request)
    {
        $language = $this->resolveLocale($request);
        $elections = ElectionResult::orderByDesc('seats_won')->get();
        $totalSeats = $elections->first()?->total_seats ?? 543;
        $majorityMark = (int) ceil($totalSeats / 2);

        // Calculate Alliance Totals
        $ndaTotal = $elections->where('alliance_name', 'NDA')->sum(fn($p) => (int)$p->seats_won + (int)$p->seats_leading);
        $ndaWon = $elections->where('alliance_name', 'NDA')->sum('seats_won');
        $ndaLead = $elections->where('alliance_name', 'NDA')->sum('seats_leading');

        $indiaTotal = $elections->where('alliance_name', 'INDIA')->sum(fn($p) => (int)$p->seats_won + (int)$p->seats_leading);
        $indiaWon = $elections->where('alliance_name', 'INDIA')->sum('seats_won');
        $indiaLead = $elections->where('alliance_name', 'INDIA')->sum('seats_leading');

        $othersTotal = $elections->whereNotIn('alliance_name', ['NDA', 'INDIA'])->sum(fn($p) => (int)$p->seats_won + (int)$p->seats_leading);
        $othersWon = $elections->whereNotIn('alliance_name', ['NDA', 'INDIA'])->sum('seats_won');
        $othersLead = $elections->whereNotIn('alliance_name', ['NDA', 'INDIA'])->sum('seats_leading');

        // Party level counts (BJP & INC)
        $bjpParty = $elections->firstWhere('party_name', 'BJP') ?? $elections->first(fn($p) => str_contains($p->party_name, 'BJP'));
        $BJPTotal = $bjpParty ? ((int)$bjpParty->seats_won + (int)$bjpParty->seats_leading) : $ndaTotal;
        $BJPWon = $bjpParty ? (int)$bjpParty->seats_won : $ndaWon;
        $BJPLead = $bjpParty ? (int)$bjpParty->seats_leading : $ndaLead;

        $incParty = $elections->firstWhere('party_name', 'INC') ?? $elections->first(fn($p) => str_contains($p->party_name, 'INC') || str_contains($p->party_name, 'Congress'));
        $INCTotal = $incParty ? ((int)$incParty->seats_won + (int)$incParty->seats_leading) : $indiaTotal;
        $INCWon = $incParty ? (int)$incParty->seats_won : $indiaWon;
        $INCLead = $incParty ? (int)$incParty->seats_leading : $indiaLead;

        // State-by-State Seat Matrix
        $stateMatrix = [
            ['state' => 'Uttar Pradesh', 'total' => 80, 'nda' => 54, 'india' => 24, 'others' => 2, 'leader' => 'NDA'],
            ['state' => 'Maharashtra', 'total' => 48, 'nda' => 28, 'india' => 19, 'others' => 1, 'leader' => 'NDA'],
            ['state' => 'West Bengal', 'total' => 42, 'nda' => 14, 'india' => 27, 'others' => 1, 'leader' => 'INDIA'],
            ['state' => 'Bihar', 'total' => 40, 'nda' => 29, 'india' => 10, 'others' => 1, 'leader' => 'NDA'],
            ['state' => 'Tamil Nadu', 'total' => 39, 'nda' => 3, 'india' => 35, 'others' => 1, 'leader' => 'INDIA'],
            ['state' => 'Madhya Pradesh', 'total' => 29, 'nda' => 28, 'india' => 1, 'others' => 0, 'leader' => 'NDA'],
            ['state' => 'Karnataka', 'total' => 28, 'nda' => 18, 'india' => 9, 'others' => 1, 'leader' => 'NDA'],
            ['state' => 'Gujarat', 'total' => 26, 'nda' => 25, 'india' => 1, 'others' => 0, 'leader' => 'NDA'],
            ['state' => 'Rajasthan', 'total' => 25, 'nda' => 17, 'india' => 7, 'others' => 1, 'leader' => 'NDA'],
            ['state' => 'Odisha', 'total' => 21, 'nda' => 16, 'india' => 2, 'others' => 3, 'leader' => 'NDA'],
            ['state' => 'Kerala', 'total' => 20, 'nda' => 1, 'india' => 18, 'others' => 1, 'leader' => 'INDIA'],
            ['state' => 'Telangana', 'total' => 17, 'nda' => 8, 'india' => 8, 'others' => 1, 'leader' => 'TIED'],
            ['state' => 'Jharkhand', 'total' => 14, 'nda' => 9, 'india' => 5, 'others' => 0, 'leader' => 'NDA'],
            ['state' => 'Assam', 'total' => 14, 'nda' => 11, 'india' => 3, 'others' => 0, 'leader' => 'NDA'],
            ['state' => 'Punjab', 'total' => 13, 'nda' => 2, 'india' => 10, 'others' => 1, 'leader' => 'INDIA'],
        ];

        // Upcoming Assembly & State Elections Schedule
        $upcomingElections = [
            ['state' => 'Goa', 'month_year' => 'Feb 2027', 'seats' => 40, 'current_ruling' => 'BJP', 'status' => 'Scheduled'],
            ['state' => 'Uttarakhand', 'month_year' => 'Feb 2027', 'seats' => 70, 'current_ruling' => 'BJP', 'status' => 'Scheduled'],
            ['state' => 'Punjab', 'month_year' => 'Feb 2027', 'seats' => 117, 'current_ruling' => 'AAP', 'status' => 'High Stakes'],
            ['state' => 'Manipur', 'month_year' => 'Mar 2027', 'seats' => 60, 'current_ruling' => 'BJP', 'status' => 'Scheduled'],
            ['state' => 'Uttar Pradesh', 'month_year' => 'Mar 2027', 'seats' => 403, 'current_ruling' => 'BJP', 'status' => 'Battleground'],
            ['state' => 'Himachal Pradesh', 'month_year' => 'Nov 2027', 'seats' => 68, 'current_ruling' => 'INC', 'status' => 'Scheduled'],
            ['state' => 'Gujarat', 'month_year' => 'Dec 2027', 'seats' => 182, 'current_ruling' => 'BJP', 'status' => 'Scheduled'],
        ];

        // Editorial Pick: Contests to Watch
        $contestsToWatch = [
            [
                'title' => 'Uttar Pradesh Assembly',
                'state' => 'Uttar Pradesh',
                'year' => '2027',
                'seats' => 403,
                'incumbent' => 'BJP (255 Seats)',
                'badge' => 'Biggest Battleground',
                'badge_color' => '#f97316',
                'summary' => 'India\'s largest legislative assembly and highest political prize. The ruling NDA defends its decisive 2022 mandate as the INDIA coalition attempts broad consolidation.',
                'parties' => [
                    ['name' => 'BJP+', 'color' => '#f97316', 'strength' => 'Incumbent Frontrunner'],
                    ['name' => 'SP + INC', 'color' => '#10b981', 'strength' => 'Primary Challenger'],
                ]
            ],
            [
                'title' => 'Punjab Assembly',
                'state' => 'Punjab',
                'year' => '2027',
                'seats' => 117,
                'incumbent' => 'AAP (92 Seats)',
                'badge' => 'Referendum on AAP',
                'badge_color' => '#0284c7',
                'summary' => 'Aam Aadmi Party\'s premier state administration faces its first major re-election test against a resurgent Congress and reorganised SAD-BJP blocks.',
                'parties' => [
                    ['name' => 'AAP', 'color' => '#0284c7', 'strength' => 'Incumbent Ruling'],
                    ['name' => 'Congress', 'color' => '#3b82f6', 'strength' => 'Principal Opposition'],
                ]
            ],
            [
                'title' => 'West Bengal Assembly',
                'state' => 'West Bengal',
                'year' => '2026',
                'seats' => 294,
                'incumbent' => 'TMC (215 Seats)',
                'badge' => 'High Polarization',
                'badge_color' => '#16a34a',
                'summary' => 'A fierce high-intensity bipolar contest between Trinamool Congress defending its fortress and the Bharatiya Janata Party aiming for the 148-seat majority benchmark.',
                'parties' => [
                    ['name' => 'TMC', 'color' => '#16a34a', 'strength' => 'Ruling Powerhouse'],
                    ['name' => 'BJP', 'color' => '#f97316', 'strength' => 'Major Challenger'],
                ]
            ],
        ];

        return view('portal.elections', [
            'elections' => $elections,
            'totalSeats' => $totalSeats,
            'majorityMark' => $majorityMark,
            'ndaTotal' => $ndaTotal,
            'ndaWon' => $ndaWon,
            'ndaLead' => $ndaLead,
            'indiaTotal' => $indiaTotal,
            'indiaWon' => $indiaWon,
            'indiaLead' => $indiaLead,
            'othersTotal' => $othersTotal,
            'othersWon' => $othersWon,
            'othersLead' => $othersLead,
            'BJPTotal' => $BJPTotal,
            'BJPWon' => $BJPWon,
            'BJPLead' => $BJPLead,
            'INCTotal' => $INCTotal,
            'INCWon' => $INCWon,
            'INCLead' => $INCLead,
            'stateMatrix' => $stateMatrix,
            'upcomingElections' => $upcomingElections,
            'contestsToWatch' => $contestsToWatch,
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
            'electionNews' => News::published()->where(function($q) {
                $q->where('title', 'like', '%election%')
                  ->orWhere('title', 'like', '%vote%')
                  ->orWhere('title', 'like', '%poll%')
                  ->orWhere('title', 'like', '%चुनाव%')
                  ->orWhere('title', 'like', '%मतदान%')
                  ->orWhere('title', 'like', '%आचार संहिता%');
            })->latest('publish_date')->take(8)->get(),
        ]);
    }

    public function sports(Request $request)
    {
        $language = $this->resolveLocale($request);
        $cricketMatches = \App\Models\CricketMatch::latest()->take(6)->get();
        $footballMatches = \Illuminate\Support\Facades\Schema::hasTable('football_matches') 
            ? \Illuminate\Support\Facades\DB::table('football_matches')->latest()->take(6)->get() 
            : collect();
        
        $sportsBaseQuery = fn () => \App\Models\News::published()
            ->where(function ($q) {
                $q->whereHas('category', function ($sub) {
                    $sub->where('slug', 'like', '%sport%')
                        ->orWhere('slug', 'like', '%cricket%')
                        ->orWhere('slug', 'like', '%football%');
                })->orWhere('title', 'like', '%cricket%')
                  ->orWhere('title', 'like', '%match%')
                  ->orWhere('title', 'like', '%score%')
                  ->orWhere('title', 'like', '%ipl%')
                  ->orWhere('title', 'like', '%football%');
            });

        $hasSportsLang = $sportsBaseQuery()->where('language', $language)->exists();

        $sportsNews = $sportsBaseQuery()
            ->when($hasSportsLang, fn ($q) => $q->where('language', $language))
            ->latest('publish_date')->paginate(12);

        return view('portal.sports', [
            'language' => $language,
            'matches' => $cricketMatches,
            'cricketMatches' => $cricketMatches,
            'footballMatches' => $footballMatches,
            'sportsNews' => $sportsNews,
            'categories' => \App\Models\Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function factChecks(Request $request)
    {
        $language = $this->resolveLocale($request);

        $hasFactCheckLang = News::published()->where('is_fact_check', true)
            ->where('language', $language)
            ->exists();

        $factChecks = News::published()->where('is_fact_check', true)
            ->when($hasFactCheckLang, fn ($q) => $q->where('language', $language))
            ->with(['category', 'author'])
            ->latest('publish_date')
            ->paginate(12);

        return view('portal.fact_check', [
            'language' => $language,
            'factChecks' => $factChecks,
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function share(Request $request, int $newsId)
    {
        $news = News::published()->findOrFail($newsId);
        $news->increment('share_count');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'share_count' => (int) $news->share_count,
                'view_count' => (int) $news->view_count,
                'formatted_shares' => number_format($news->share_count),
                'formatted_views' => number_format($news->view_count),
            ]);
        }

        return back();
    }

    public function newsStats(int $newsId)
    {
        $news = News::published()->select(['id', 'view_count', 'share_count'])->findOrFail($newsId);

        return response()->json([
            'success' => true,
            'news_id' => $news->id,
            'view_count' => (int) $news->view_count,
            'share_count' => (int) $news->share_count,
            'formatted_views' => number_format($news->view_count),
            'formatted_shares' => number_format($news->share_count),
        ]);
    }

    /**
     * Stream high-fidelity TTS audio for English, Hindi, and regional languages.
     */
    public function ttsStream(Request $request, \App\Services\KokoroTtsService $kokoroTts)
    {
        $text = trim($request->get('text', ''));
        $defaultLang = config('app.locale', 'hi');
        $lang = strtolower($request->get('lang', $defaultLang));
        $speed = (float) $request->get('speed', 1.0);

        if (!in_array($lang, ['en', 'hi', 'gu', 'mr', 'bn', 'ta'], true)) {
            $lang = $defaultLang;
        }

        if (empty($text)) {
            return response('', 400);
        }

        // Cache generated audio for 7 days
        $cacheKey = 'tts_v2_' . $lang . '_' . md5($text . '_' . $speed);

        $b64 = Cache::remember($cacheKey, 86400 * 7, function () use ($kokoroTts, $text, $lang, $speed) {
            $audioData = $kokoroTts->synthesize($text, $lang, $speed);
            return $audioData ? base64_encode($audioData) : '';
        });

        $audio = $b64 ? base64_decode($b64) : null;

        if (empty($audio)) {
            return response('TTS generation unavailable', 502);
        }

        return response($audio, 200, [
            'Content-Type' => 'audio/mpeg',
            'Content-Length' => strlen($audio),
            'Cache-Control' => 'public, max-age=604800, immutable',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    public function liveBreaking(Request $request)
    {
        $breakingNews = News::published()
            ->where('is_breaking', true)
            ->latest('publish_date')
            ->take(8)
            ->get(['id', 'title', 'slug', 'publish_date', 'short_description']);

        return response()->json([
            'status' => 'success',
            'count' => $breakingNews->count(),
            'breaking' => $breakingNews->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'time_ago' => $item->publish_date?->diffForHumans() ?? 'Just now',
                ];
            }),
        ]);
    }

    public function comment(Request $request, int $newsId)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'comment' => ['required', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ]);

        $news = News::published()->findOrFail($newsId);
        $user = Auth::user();

        Comment::create([
            'news_id' => $news->id,
            'user_id' => $user?->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'comment' => $data['comment'],
            'status' => 'approved',
            'ip_address' => $request->ip(),
            'parent_id' => $data['parent_id'] ?? null,
        ]);

        return back()->with('status', 'Your comment has been published successfully!');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.home');
        }

        return view('portal.login', [
            'categories' => Category::where('is_active', true)->orderBy('order_index')->get(),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'The provided login details are incorrect.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages(['email' => 'This account is currently deactivated. Please contact support.']);
        }

        return redirect()->intended(route('admin.home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}