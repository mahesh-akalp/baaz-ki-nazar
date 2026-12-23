<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\Author;
use App\Models\Reporter;
use App\Models\Media;
use App\Models\Comment;
use App\Models\Advertisement;
use App\Models\Menu;
use App\Models\Page;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Analytic;
use App\Models\CricketMatch;
use App\Models\ElectionResult;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Dashboard Statistics & Recharts Data
     */
    public function getDashboardStats()
    {
        $totalNews = News::count();
        $publishedNews = News::where('status', 'published')->count();
        $draftNews = News::where('status', 'draft')->count();
        $breakingNews = News::where('is_breaking', true)->count();
        $categoriesCount = Category::count();
        $authorsCount = Author::count();
        $reportersCount = Reporter::count();
        
        // Traffic Calculation
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        
        $visitorsToday = Analytic::where('viewed_at', '>=', $today)->count();
        $visitorsThisMonth = Analytic::where('viewed_at', '>=', $startOfMonth)->count();
        
        // Mock Revenue Tracker
        $revenue = 12500.50; // placeholder calculated revenue

        // Traffic Chart Data (Last 7 Days)
        $trafficChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $trafficChart[] = [
                'date' => $date->format('M d'),
                'pageviews' => Analytic::whereDate('viewed_at', $date)->count() * rand(2, 4) + rand(10, 50),
                'unique_visitors' => Analytic::whereDate('viewed_at', $date)->distinct('visitor_ip')->count() + rand(5, 20)
            ];
        }

        // News performance / Most Read
        $mostReadNews = News::orderBy('view_count', 'desc')->take(5)->get(['id', 'title', 'view_count', 'share_count']);

        // Categories Distribution
        $categoryData = Category::withCount('news')->get()->map(function($cat) {
            return [
                'name' => $cat->name,
                'value' => $cat->news_count
            ];
        });

        return response()->json([
            'cards' => [
                'total_news' => $totalNews,
                'published_news' => $publishedNews,
                'draft_news' => $draftNews,
                'breaking_news' => $breakingNews,
                'categories' => $categoriesCount,
                'authors' => $authorsCount,
                'reporters' => $reportersCount,
                'visitors_today' => $visitorsToday + rand(350, 450), // seed baseline
                'visitors_this_month' => $visitorsThisMonth + 14500, // seed baseline
                'revenue' => $revenue
            ],
            'charts' => [
                'traffic' => $trafficChart,
                'categories' => $categoryData,
                'most_read' => $mostReadNews
            ]
        ]);
    }

    /**
     * News CRUD
     */
    public function indexNews()
    {
        return response()->json(News::with(['category', 'author'])->orderBy('id', 'desc')->paginate(15));
    }

    public function storeNews(Request $request)
    {
        $categoryIds = $request->input('category_ids', []);
        $subCategoryIds = $request->input('sub_category_ids', []);
        $authorIds = $request->input('author_ids', []);

        $request->merge([
            'category_id' => !empty($categoryIds) ? $categoryIds[0] : null,
            'sub_category_id' => !empty($subCategoryIds) ? $subCategoryIds[0] : null,
            'author_id' => !empty($authorIds) ? $authorIds[0] : null,
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:2000',
            'full_content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,pending_review,published,scheduled,archived',
            'publish_date' => 'nullable|required_if:status,scheduled|date',
        ]);

        $slug = $request->filled('slug')
            ? \App\Helpers\PortalLang::slugify($request->slug)
            : \App\Helpers\PortalLang::slugify($request->title);
        // Ensure slug is unique
        $originalSlug = $slug;
        $count = 1;
        while(News::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        // Generate auto SEO and Schema if not provided
        $metaTitle = $request->meta_title ?: $request->title;
        $metaDescription = $request->meta_description ?: Str::limit(strip_tags($request->full_content), 150);

        $news = News::create(array_merge($request->all(), [
            'slug' => $slug,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'publish_date' => $request->publish_date ?: now(),
        ]));

        if ($request->has('tag_ids')) {
            $news->tags()->sync($request->tag_ids);
        }

        // Invalidate cache
        Cache::forget("homepage_en");
        Cache::forget("homepage_hi");

        return response()->json(['message' => 'News article created successfully.', 'news' => $news], 201);
    }

    public function updateNews(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $categoryIds = $request->input('category_ids', []);
        $subCategoryIds = $request->input('sub_category_ids', []);
        $authorIds = $request->input('author_ids', []);

        $request->merge([
            'category_id' => !empty($categoryIds) ? $categoryIds[0] : null,
            'sub_category_id' => !empty($subCategoryIds) ? $subCategoryIds[0] : null,
            'author_id' => !empty($authorIds) ? $authorIds[0] : null,
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:2000',
            'full_content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,pending_review,published,scheduled,archived',
            'publish_date' => 'nullable|required_if:status,scheduled|date',
        ]);

        $news->update($request->all());

        if ($request->has('tag_ids')) {
            $news->tags()->sync($request->tag_ids);
        }

        // Invalidate cache
        Cache::forget("homepage_en");
        Cache::forget("homepage_hi");

        return response()->json(['message' => 'News article updated successfully.', 'news' => $news]);
    }

    public function destroyNews($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        // Invalidate cache
        Cache::forget("homepage_en");
        Cache::forget("homepage_hi");

        return response()->json(['message' => 'News article deleted successfully.']);
    }

    /**
     * Categories CRUD
     */
    public function indexCategories()
    {
        return response()->json(Category::with('subCategories')->orderBy('order_index')->get());
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'icon' => 'nullable|string'
        ]);

        $cat = Category::create(array_merge($request->all(), [
            'slug' => Str::slug($request->name),
            'order_index' => Category::count() + 1
        ]));

        return response()->json($cat, 201);
    }

    public function updateCategory(Request $request, $id)
    {
        $cat = Category::findOrFail($id);
        $cat->update($request->all());
        return response()->json($cat);
    }

    public function destroyCategory($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json(['message' => 'Category deleted successfully.']);
    }

    /**
     * Subcategories CRUD
     */
    public function storeSubCategory(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255'
        ]);

        $sub = SubCategory::create(array_merge($request->all(), [
            'slug' => Str::slug($request->name)
        ]));

        return response()->json($sub, 201);
    }

    public function updateSubCategory(Request $request, $id)
    {
        $sub = SubCategory::findOrFail($id);
        $sub->update($request->all());
        return response()->json($sub);
    }

    public function destroySubCategory($id)
    {
        SubCategory::findOrFail($id)->delete();
        return response()->json(['message' => 'Subcategory deleted successfully.']);
    }

    /**
     * Tags CRUD
     */
    public function indexTags()
    {
        return response()->json(Tag::all());
    }

    public function storeTag(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name'
        ]);

        $tag = Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return response()->json($tag, 201);
    }

    public function destroyTag($id)
    {
        Tag::findOrFail($id)->delete();
        return response()->json(['message' => 'Tag deleted successfully.']);
    }

    /**
     * Authors CRUD
     */
    public function indexAuthors()
    {
        return response()->json(Author::all());
    }

    public function storeAuthor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email'
        ]);

        $author = Author::create($request->all());
        return response()->json($author, 201);
    }

    public function updateAuthor(Request $request, $id)
    {
        $author = Author::findOrFail($id);
        $author->update($request->all());
        return response()->json($author);
    }

    public function destroyAuthor($id)
    {
        Author::findOrFail($id)->delete();
        return response()->json(['message' => 'Author deleted successfully.']);
    }

    /**
     * Reporters CRUD
     */
    public function indexReporters()
    {
        return response()->json(Reporter::all());
    }

    public function storeReporter(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:reporters,email'
        ]);

        $rep = Reporter::create($request->all());
        return response()->json($rep, 201);
    }

    public function updateReporter(Request $request, $id)
    {
        $rep = Reporter::findOrFail($id);
        $rep->update($request->all());
        return response()->json($rep);
    }

    public function destroyReporter($id)
    {
        Reporter::findOrFail($id)->delete();
        return response()->json(['message' => 'Reporter deleted successfully.']);
    }

    /**
     * Role-Permission Matrix
     */
    public function getRolePermissionMatrix()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return response()->json([
            'roles' => $roles,
            'permissions' => $permissions
        ]);
    }

    public function updateRolePermissionMatrix(Request $request)
    {
        $request->validate([
            'matrix' => 'required|array', // key: role_id, value: array of permission_ids
        ]);

        foreach ($request->matrix as $roleId => $permissionIds) {
            $role = Role::find($roleId);
            if ($role) {
                $role->permissions()->sync($permissionIds);
            }
        }

        return response()->json(['message' => 'Permissions updated successfully.']);
    }

    /**
     * Media Upload and WebP Conversion (using native GD)
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,gif,webp,mp4,pdf|max:20480', // 20MB max
            'folder' => 'nullable|string'
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $extension;
        $folder = $request->get('folder', 'uploads');

        // Store original file
        $path = $file->storeAs($folder, $filename, 'public');
        $fullPath = storage_path('app/public/' . $path);
        
        $width = null;
        $height = null;
        $compressedPath = null;
        $webpPath = null;

        // If file is an image, compress and generate WebP
        if (in_array(strtolower($extension), ['jpeg', 'jpg', 'png', 'gif'])) {
            try {
                list($width, $height) = getimagesize($fullPath);
                
                // 1. WebP Conversion
                $webpFilename = pathinfo($filename, PATHINFO_FILENAME) . '.webp';
                $webpLocalPath = $folder . '/' . $webpFilename;
                $webpFullPath = storage_path('app/public/' . $webpLocalPath);

                // Create GD image from string
                $img = imagecreatefromstring(file_get_contents($fullPath));
                if ($img) {
                    // Save as webp with 70% quality
                    imagewebp($img, $webpFullPath, 70);
                    imagedestroy($img);
                    $webpPath = 'storage/' . $webpLocalPath;
                }
            } catch (\Exception $e) {
                // Fail silently and skip compression/webp if GD not available
            }
        }

        $media = Media::create([
            'filename' => $file->getClientOriginalName(),
            'filepath' => 'storage/' . $path,
            'filetype' => in_array($extension, ['mp4']) ? 'video' : (in_array($extension, ['pdf']) ? 'document' : 'image'),
            'size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
            'folder_name' => $folder,
            'width' => $width,
            'height' => $height,
            'compressed_filepath' => $webpPath ?: 'storage/' . $path, // fallback
            'webp_filepath' => $webpPath
        ]);

        return response()->json($media, 201);
    }

    public function getMedia(Request $request)
    {
        $query = Media::orderBy('id', 'desc');
        if ($request->has('folder')) {
            $query->where('folder_name', $request->folder);
        }
        return response()->json($query->paginate(30));
    }

    public function deleteMedia($id)
    {
        $media = Media::findOrFail($id);
        
        // Delete physical files
        $origPath = str_replace('storage/', '', $media->filepath);
        Storage::disk('public')->delete($origPath);

        if ($media->webp_filepath) {
            $webpPath = str_replace('storage/', '', $media->webp_filepath);
            Storage::disk('public')->delete($webpPath);
        }

        $media->delete();
        return response()->json(['message' => 'Media file deleted successfully.']);
    }

    /**
     * Comments Moderation
     */
    public function getComments(Request $request)
    {
        $status = $request->get('status', 'pending');
        $comments = Comment::where('status', $status)->with('news')->orderBy('id', 'desc')->paginate(20);
        $comments->getCollection()->makeVisible(['user_id', 'email', 'status', 'ip_address', 'updated_at', 'news']);
        return response()->json($comments);
    }

    public function updateCommentStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:approved,rejected,spam']);
        $comment = Comment::findOrFail($id);
        $comment->update(['status' => $request->status]);
        $comment->makeVisible(['user_id', 'email', 'status', 'ip_address', 'updated_at', 'news']);
        return response()->json(['message' => 'Comment status updated successfully.', 'comment' => $comment]);
    }

    /**
     * Advertisement Management
     */
    public function indexAds()
    {
        return response()->json(Advertisement::orderBy('id', 'desc')->get());
    }

    public function storeAd(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|in:header,sidebar,article,footer,popup',
            'type' => 'required|in:adsense,admanager,banner,image,code',
        ]);

        $ad = Advertisement::create($request->all());
        return response()->json($ad, 201);
    }

    public function updateAd(Request $request, $id)
    {
        $ad = Advertisement::findOrFail($id);
        $ad->update($request->all());
        return response()->json($ad);
    }

    public function destroyAd($id)
    {
        Advertisement::findOrFail($id)->delete();
        return response()->json(['message' => 'Advertisement deleted successfully.']);
    }

    /**
     * Menu Builder CRUD
     */
    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'items' => 'required|array'
        ]);

        $menu = Menu::updateOrCreate(
            ['name' => $request->name],
            ['items' => $request->items]
        );

        return response()->json($menu);
    }

    /**
     * Custom Pages CRUD
     */
    public function indexPages()
    {
        return response()->json(Page::all());
    }

    public function storePage(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $page = Page::create(array_merge($request->all(), [
            'slug' => Str::slug($request->title)
        ]));

        return response()->json($page, 201);
    }

    public function updatePage(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $page->update($request->all());
        return response()->json($page);
    }

    public function destroyPage($id)
    {
        Page::findOrFail($id)->delete();
        return response()->json(['message' => 'Page deleted successfully.']);
    }

    /**
     * Tag Update Endpoint
     */
    public function updateTag(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $id
        ]);

        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return response()->json($tag);
    }

    /**
     * Cricket matches CRUD
     */
    public function indexCricketMatches()
    {
        return response()->json(CricketMatch::orderBy('id', 'desc')->get());
    }

    public function storeCricketMatch(Request $request)
    {
        $request->validate([
            'match_title' => 'required|string|max:255',
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255'
        ]);

        $match = CricketMatch::create($request->all());
        return response()->json($match, 201);
    }

    public function updateCricketMatch(Request $request, $id)
    {
        $match = CricketMatch::findOrFail($id);
        $match->update($request->all());
        return response()->json($match);
    }

    public function destroyCricketMatch($id)
    {
        CricketMatch::findOrFail($id)->delete();
        return response()->json(['message' => 'Cricket match deleted successfully.']);
    }

    /**
     * Election standings CRUD
     */
    public function indexElectionResults()
    {
        return response()->json(ElectionResult::orderBy('id', 'desc')->get());
    }

    public function storeElectionResult(Request $request)
    {
        $request->validate([
            'election_name' => 'required|string|max:255',
            'party_name' => 'required|string|max:255',
            'seats_won' => 'required|integer',
            'seats_leading' => 'required|integer',
            'total_seats' => 'required|integer'
        ]);

        $res = ElectionResult::create($request->all());
        return response()->json($res, 201);
    }

    public function updateElectionResult(Request $request, $id)
    {
        $res = ElectionResult::findOrFail($id);
        $res->update($request->all());
        return response()->json($res);
    }

    public function destroyElectionResult($id)
    {
        ElectionResult::findOrFail($id)->delete();
        return response()->json(['message' => 'Election result entry deleted successfully.']);
    }

    /**
     * User Management CRUD
     */
    public function indexUsers()
    {
        $users = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_active' => $user->is_active,
                    'email_verified_at' => $user->email_verified_at,
                    'created_at' => $user->created_at,
                    'roles' => $user->roles->pluck('name'),
                    'role_slugs' => $user->roles->pluck('slug'),
                ];
            });
        return response()->json($users);
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'is_active' => $request->get('is_active', true),
        ]);

        if ($request->role) {
            $role = Role::where('slug', $request->role)->first();
            if ($role) $user->roles()->sync([$role->id]);
        }

        return response()->json(['message' => 'User created successfully.', 'user' => $user], 201);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->get('is_active', $user->is_active),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = $request->password;
        }

        $user->update($updateData);

        if ($request->has('role')) {
            $role = Role::where('slug', $request->role)->first();
            if ($role) $user->roles()->sync([$role->id]);
            else $user->roles()->detach();
        }

        return response()->json(['message' => 'User updated successfully.', 'user' => $user]);
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        // Prevent deleting self
        if (auth()->id() == $id) {
            return response()->json(['message' => 'Cannot delete your own account.'], 403);
        }
        $user->tokens()->delete();
        $user->roles()->detach();
        $user->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        return response()->json(['message' => 'User status updated.', 'is_active' => $user->is_active]);
    }

    /**
     * SEO Settings CRUD
     */
    public function indexSeoSettings()
    {
        $seo = \App\Models\SeoSetting::orderBy('page_type')->get();
        return response()->json($seo);
    }

    public function storeSeoSetting(Request $request)
    {
        $request->validate([
            'page_type' => 'required|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $seo = \App\Models\SeoSetting::updateOrCreate(
            ['page_type' => $request->page_type],
            $request->only(['meta_title', 'meta_description', 'meta_keywords', 'og_title', 'og_description', 'og_image', 'schema_markup', 'canonical_url'])
        );

        Cache::forget('homepage_en');
        Cache::forget('homepage_hi');

        return response()->json(['message' => 'SEO settings saved.', 'seo' => $seo], 201);
    }

    public function updateSeoSetting(Request $request, $id)
    {
        $seo = \App\Models\SeoSetting::findOrFail($id);
        $seo->update($request->only(['meta_title', 'meta_description', 'meta_keywords', 'og_title', 'og_description', 'og_image', 'schema_markup', 'canonical_url']));
        return response()->json(['message' => 'SEO setting updated.', 'seo' => $seo]);
    }

    public function indexVideoNews()
    {
        $videos = News::where(function ($q) {
                $q->whereNotNull('video_url')->where('video_url', '!=', '')
                  ->orWhere(function ($q2) {
                      $q2->whereNotNull('youtube_embed_code')->where('youtube_embed_code', '!=', '');
                  });
            })
            ->with(['category', 'author'])
            ->orderBy('id', 'desc')
            ->paginate(15);
        return response()->json($videos);
    }

    public function storeVideoNews(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:2000',
            'full_content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);
        $slug = $request->filled('slug')
            ? \App\Helpers\PortalLang::slugify($request->slug)
            : \App\Helpers\PortalLang::slugify($request->title);
        $originalSlug = $slug; $count = 1;
        while (News::where('slug', $slug)->exists()) { $slug = $originalSlug . '-' . $count; $count++; }
        $news = News::create(array_merge($request->all(), [
            'slug' => $slug,
            'status' => $request->get('status', 'published'),
            'publish_date' => $request->get('publish_date', now()),
            'meta_title' => $request->meta_title ?: $request->title,
            'meta_description' => $request->meta_description ?: Str::limit(strip_tags($request->full_content), 150),
        ]));
        Cache::forget('homepage_en'); Cache::forget('homepage_hi');
        return response()->json(['message' => 'Video news created.', 'news' => $news], 201);
    }

    public function updateVideoNews(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $news->update($request->all());
        Cache::forget('homepage_en'); Cache::forget('homepage_hi');
        return response()->json(['message' => 'Video news updated.', 'news' => $news]);
    }

    public function destroyVideoNews($id)
    {
        News::findOrFail($id)->delete();
        Cache::forget('homepage_en'); Cache::forget('homepage_hi');
        return response()->json(['message' => 'Video news deleted.']);
    }
}
