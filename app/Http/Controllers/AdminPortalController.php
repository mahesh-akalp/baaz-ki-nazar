<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Author;
use App\Models\Category;
use App\Models\Comment;
use App\Models\CricketMatch;
use App\Models\ElectionResult;
use App\Models\Media;
use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use App\Models\Permission;
use App\Models\Reporter;
use App\Models\Role;
use App\Models\SeoSetting;
use App\Models\SocialLink;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Support\AdminAccess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminPortalController extends Controller
{
    private function definitions(): array
    {
        $select = fn (string $name, string $label, array $options, bool $required = false) => compact('name', 'label', 'options', 'required') + ['type' => 'select'];
        $text = fn (string $name, string $label, bool $required = false, ?int $max = null) => compact('name', 'label', 'required', 'max') + ['type' => 'text'];
        $area = fn (string $name, string $label, bool $required = false, ?int $max = null) => compact('name', 'label', 'required', 'max') + ['type' => 'textarea'];
        $check = fn (string $name, string $label) => compact('name', 'label') + ['type' => 'checkbox'];
        $date = fn (string $name, string $label) => compact('name', 'label') + ['type' => 'datetime-local'];
        $image = fn (string $name, string $label, bool $required = false) => compact('name', 'label', 'required') + ['type' => 'image'];
        $roles = Role::query()->when(!Auth::user()->hasRole('super_admin'), fn ($query) => $query->where('slug', '!=', 'super_admin'))
            ->orderBy('name')->pluck('name', 'id')->all();
        $taxonomy = fn (string $name, string $label) => compact('name', 'label') + ['type' => 'taxonomy'];    

        // Staff who can't publish may only save drafts and send them for review.
        // The publish date is set when an editor publishes.
        $canPublish = AdminAccess::canPublishNews(Auth::user());
        $newsStatus = fn (array $published) => $select('status', 'Status', $canPublish
            ? ['draft' => 'Draft', 'pending_review' => 'Pending review'] + $published
            : ['draft' => 'Draft', 'pending_review' => 'Send for review'], true);
        $publishDate = $canPublish ? [$date('publish_date', 'Publish date (India time)')] : [];

        return [
            'news' => ['label' => 'News Desk', 'permission' => 'create_news', 'model' => News::class,
            'columns' => ['title', 'category_id', 'status', 'language', 'publish_date'],
            'fields' => [$text('title', 'Title', true, 255), $area('subtitle', 'Subtitle', false, 2000), $area('short_description', 'Summary'), $area('full_content', 'Article content', true), $select('category_id', 'Primary category', Category::orderBy('order_index')->pluck('name', 'id')->all(), true), $taxonomy('taxonomy', 'Categories and divisions'), $select('author_id', 'Author', Author::orderBy('name')->pluck('name', 'id')->all()), $image('featured_image', 'Featured image'), $select('language', 'Language', ['en' => 'English', 'hi' => 'Hindi'], true), $newsStatus(['published' => 'Published', 'scheduled' => 'Scheduled', 'archived' => 'Archived']), ...$publishDate, $check('is_featured', 'Featured'), $check('is_breaking', 'Breaking'), $check('is_trending', 'Trending'), $check('is_exclusive', 'Exclusive')]],
            'categories' => ['label' => 'Categories', 'permission' => 'manage_categories', 'model' => Category::class, 'columns' => ['name', 'slug', 'order_index', 'is_active'], 'fields' => [$text('name', 'Name', true), $text('slug', 'Slug', true), $text('icon', 'Icon name'), $text('banner', 'Banner URL'), $text('order_index', 'Display order'), $check('is_active', 'Active')]],
            'subcategories' => ['label' => 'Subcategories', 'permission' => 'manage_categories', 'model' => SubCategory::class, 'columns' => ['name', 'category_id', 'slug', 'is_active'], 'fields' => [$text('name', 'Name', true), $select('category_id', 'Category', Category::orderBy('name')->pluck('name', 'id')->all(), true), $text('slug', 'Slug', true), $check('is_active', 'Active')]],
            'tags' => ['label' => 'Tags', 'permission' => 'manage_tags', 'model' => Tag::class, 'columns' => ['name', 'slug'], 'fields' => [$text('name', 'Name', true), $text('slug', 'Slug', true), $text('meta_title', 'SEO title'), $area('meta_description', 'SEO description'), $text('seo_keywords', 'SEO keywords')]],
            'authors' => ['label' => 'Authors', 'permission' => 'manage_users', 'model' => Author::class, 'columns' => ['name', 'designation', 'email', 'mobile'], 'fields' => [$text('name', 'Name', true), $text('designation', 'Designation'), $image('profile_photo', 'Profile photo'), $area('biography', 'Biography'), $text('email', 'Email', true), $text('mobile', 'Mobile')]],
            'reporters' => ['label' => 'Reporters', 'permission' => 'manage_users', 'model' => Reporter::class, 'columns' => ['name', 'state', 'district', 'email'], 'fields' => [$text('name', 'Name', true), $text('state', 'State'), $text('district', 'District'), $text('contact', 'Contact'), $text('email', 'Email', true), $image('photo', 'Photo')]],
            'cricket' => ['label' => 'Cricket scores', 'permission' => 'publish_news', 'model' => CricketMatch::class, 'columns' => ['match_title', 'team_a', 'team_a_score', 'team_b', 'team_b_score', 'is_live'], 'fields' => [$text('match_title', 'Match title', true), $text('team_a', 'Team A', true), $text('team_a_score', 'Team A score'), $text('team_b', 'Team B', true), $text('team_b_score', 'Team B score'), $area('status_message', 'Status'), $check('is_live', 'Live')]],
            'elections' => ['label' => 'Election results', 'permission' => 'publish_news', 'model' => ElectionResult::class, 'columns' => ['election_name', 'party_name', 'alliance_name', 'seats_won', 'seats_leading'], 'fields' => [$text('election_name', 'Election', true), $text('party_name', 'Party', true), $text('alliance_name', 'Alliance'), $text('seats_won', 'Seats won'), $text('seats_leading', 'Seats leading'), $text('total_seats', 'Total seats'), $text('party_color', 'Party color')]],
            'videos' => ['label' => 'Video news', 'permission' => 'create_news', 'model' => News::class, 'video_only' => true, 'columns' => ['title', 'video_url', 'youtube_embed_code', 'status'], 'fields' => [$text('title', 'Title', true, 255), $select('category_id', 'Primary category', Category::orderBy('order_index')->pluck('name', 'id')->all(), true), $taxonomy('taxonomy', 'Categories and divisions'), $area('short_description', 'Summary'), $area('full_content', 'Article content', true), $text('video_url', 'Video URL'), $text('youtube_embed_code', 'YouTube embed URL'), $image('featured_image', 'Thumbnail'), $select('language', 'Language', ['en' => 'English', 'hi' => 'Hindi'], true), $newsStatus(['published' => 'Published']), ...$publishDate]],
            'users' => ['label' => 'User management', 'permission' => 'manage_users', 'model' => User::class, 'columns' => ['name', 'email', 'is_active'], 'fields' => [$text('name', 'Name', true), $text('email', 'Email', true), ['name' => 'password', 'label' => 'Password (leave blank when editing)', 'type' => 'password'], $select('role_id', 'Role', $roles, true), $check('is_active', 'Active')]],
            'ads' => ['label' => 'Advertisements', 'permission' => 'manage_ads', 'model' => Advertisement::class, 'columns' => ['title', 'position', 'type', 'is_active'], 'fields' => [$text('title', 'Title', true), $select('position', 'Position', ['header' => 'Header', 'sidebar' => 'Sidebar', 'article' => 'In content', 'footer' => 'Footer'], true), $select('type', 'Type', ['image' => 'Image', 'code' => 'Code'], true), $area('code', 'Ad code'), $text('image_path', 'Image path or URL'), $text('destination_url', 'Destination URL'), $date('start_date', 'Start date'), $date('end_date', 'End date'), $check('is_active', 'Active')]],
            'seo' => ['label' => 'SEO settings', 'permission' => 'manage_seo', 'model' => SeoSetting::class, 'columns' => ['page_type', 'meta_title', 'meta_description'], 'fields' => [$text('page_type', 'Page type', true), $text('meta_title', 'Meta title'), $area('meta_description', 'Meta description'), $text('meta_keywords', 'Meta keywords'), $area('additional_tags', 'Additional tags (JSON)')]],
            'menus' => ['label' => 'Menus', 'permission' => 'manage_categories', 'model' => Menu::class, 'columns' => ['name', 'items'], 'fields' => [$text('name', 'Menu name', true), $area('items', 'Menu items (JSON)', true)]],
            'social-links' => ['label' => 'Social Links', 'permission' => 'manage_categories', 'model' => SocialLink::class, 'columns' => ['platform', 'name', 'url', 'order_index', 'is_active'], 'fields' => [$select('platform', 'Platform', SocialLink::PLATFORMS, true), $text('name', 'Name', true, 100), $text('url', 'URL', true, 2048), $text('order_index', 'Display order'), $check('is_active', 'Active')]],
            'pages' => ['label' => 'Static pages', 'permission' => 'manage_seo', 'model' => Page::class, 'columns' => ['title', 'slug', 'is_active'], 'fields' => [$text('title', 'Title', true), $text('slug', 'Slug', true), $area('content', 'Page content', true), $check('is_active', 'Active')]],
            'comments' => ['label' => 'Comment moderation', 'permission' => 'view_analytics', 'model' => Comment::class, 'columns' => ['name', 'email', 'comment', 'status'], 'fields' => [$select('status', 'Status', ['pending' => 'Pending', 'approved' => 'Approved', 'spam' => 'Spam'], true)]],
        ];
    }

    private function definition(string $resource): array
    {
        $definitions = $this->definitions();
        abort_unless(isset($definitions[$resource]), 404);
        $definition = $definitions[$resource];
        abort_unless(Auth::user()->hasRole('super_admin') || Auth::user()->hasPermission($definition['permission']), 403);
        return $definition;
    }

    /** Records this person may work with. News is limited to their own unless they can edit everyone's. */
    private function records(array $definition, string $resource): Builder
    {
        return $definition['model']::query()
            ->when(
                in_array($resource, ['news', 'videos'], true) && !AdminAccess::seesAllNews(Auth::user()),
                fn (Builder $query) => $query->where('created_by', Auth::id())
            );
    }

    public function dashboard()
    {
        // Staff who can't see the dashboard go to the first page their role allows
        if (!AdminAccess::canOpen(Auth::user(), 'dashboard')) {
            $url = AdminAccess::firstUrl(Auth::user());

            return $url ? redirect()->to($url) : response()->view('admin.no-access', [], 403);
        }

        return view('admin.dashboard', [
            'newsCount' => News::count(),
            'publishedCount' => News::published()->count(),
            'draftCount' => News::where('status', 'draft')->count(),
            'commentsCount' => Comment::where('status', 'pending')->count(),
        ]);
    }

    public function index(string $resource)
    {
        $definition = $this->definition($resource);
        $query = $this->records($definition, $resource);
        if (!empty($definition['video_only'])) {
            $query->where(fn ($video) => $video->whereNotNull('video_url')->orWhereNotNull('youtube_embed_code'));
        }
        if ($resource === 'users') {
            $query->with('roles');
        }

        $taxonomyCategories = collect();
        if (in_array($resource, ['news', 'videos'], true)) {
            $query->with(['categories', 'subCategories']);
            $taxonomyCategories = Category::where('is_active', true)
                ->with(['subCategories' => fn ($q) => $q->where('is_active', true)])
                ->orderBy('order_index')->get();
        }

        if ($resource === 'social-links') {
            $query->orderBy('order_index')->orderBy('id');
        } else {
            $query->latest();
        }
        return view('admin.resources.index', [
            'resource' => $resource,
            'definition' => $definition,
            'fields' => $definition['fields'],
            'items' => $query->paginate(20),
            'taxonomyCategories' => $taxonomyCategories,
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $definition = $this->definition($resource);
        if ($resource === 'comments') {
            abort(405);
        }

        $data = $this->validatedData($request, $definition, $resource, false);
        $this->checkSchedule($data);
        if ($resource === 'users') {
            $roleId = $data['role_id'];
            unset($data['role_id']);
            $data['password'] = Hash::make($data['password']);
            $data['email_verified_at'] = now();
            $record = User::create($data);
            $record->roles()->sync([$roleId]);
        } else {
            $record = $definition['model']::create($data);
            if (in_array($resource, ['news', 'videos'], true)) {
                $record->syncTaxonomy($data['category_ids'] ?? [], $data['sub_category_ids'] ?? []);
            }
        }

        $this->flushNewsCache($resource);
        return redirect()->route('admin.resources.index', $resource)->with('status', $definition['label'].' item created.');
    }

    public function update(Request $request, string $resource, int $id)
    {
        $definition = $this->definition($resource);
        $record = $this->records($definition, $resource)->findOrFail($id);
        if ($record instanceof News && !AdminAccess::canChangeNews(Auth::user(), $record)) {
            throw ValidationException::withMessages(['status' => 'This article is already published, scheduled or archived. Please ask an editor to change it.']);
        }
        $data = $this->validatedData($request, $definition, $resource, true);
        $this->checkSchedule($data, $record instanceof News ? $record : null);

        if ($resource === 'users') {
            $roleId = $data['role_id'];
            unset($data['role_id']);
            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                $data['password'] = Hash::make($data['password']);
            }
            $record->update($data);
            $record->roles()->sync([$roleId]);
        } else {
            $record->update($data);
            if (in_array($resource, ['news', 'videos'], true)) {
                $record->syncTaxonomy($data['category_ids'] ?? [], $data['sub_category_ids'] ?? []);
            }
        }

        $this->flushNewsCache($resource);
        return redirect()->route('admin.resources.index', $resource)->with('status', $definition['label'].' item updated.');
    }

    public function destroy(string $resource, int $id)
    {
        $definition = $this->definition($resource);
        abort_if($resource === 'comments' && !Auth::user()->hasRole('super_admin'), 403);
        $record = $this->records($definition, $resource)->findOrFail($id);
        abort_if($record instanceof News && !AdminAccess::canDeleteNews(Auth::user()), 403);
        abort_if($record instanceof User && $record->is(Auth::user()), 422, 'You cannot delete your own account.');
        $record->delete();
        $this->flushNewsCache($resource);
        return redirect()->route('admin.resources.index', $resource)->with('status', $definition['label'].' item deleted.');
    }

    public function uploadMedia(Request $request)
    {
        $definition = $this->definition('authors');
        $request->validate(['file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,mp4,pdf']]);
        $file = $request->file('file');
        $path = $file->store('uploads', 'public');

        $mirrorDir = public_path('storage/uploads');
        if (!is_dir($mirrorDir)) {
            @mkdir($mirrorDir, 0755, true);
        }
        $sourcePath = storage_path('app/public/'.$path);
        if (file_exists($sourcePath)) {
            @copy($sourcePath, $mirrorDir.'/'.basename($path));
        }

        Media::create([
            'filename' => $file->getClientOriginalName(),
            'filepath' => 'storage/'.$path,
            'filetype' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'folder_name' => 'uploads',
        ]);
        return redirect()->route('admin.media')->with('status', 'File uploaded.');
    }

    public function uploadEditorImage(Request $request)
    {
        abort_unless(Auth::user()->hasRole('super_admin') || Auth::user()->hasPermission('create_news'), 403);
        $request->validate(['image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']]);

        $file = $request->file('image');
        $path = $file->store('uploads', 'public');

        $mirrorDir = public_path('storage/uploads');
        if (!is_dir($mirrorDir)) {
            @mkdir($mirrorDir, 0755, true);
        }
        $sourcePath = storage_path('app/public/'.$path);
        if (file_exists($sourcePath)) {
            @copy($sourcePath, $mirrorDir.'/'.basename($path));
        }

        Media::create([
            'filename' => $file->getClientOriginalName(),
            'filepath' => 'storage/'.$path,
            'filetype' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'folder_name' => 'uploads',
        ]);

        return response()->json(['url' => asset('storage/'.$path)]);
    }

    public function media()
    {
        $this->definition('authors');
        return view('admin.resources.media', ['items' => Media::latest()->paginate(30)]);
    }

    public function permissions()
    {
        abort_unless(Auth::user()->hasRole('super_admin'), 403);
        return view('admin.permissions', ['roles' => Role::with('permissions')->orderBy('name')->get(), 'permissions' => Permission::orderBy('name')->get()]);
    }

    public function updatePermissions(Request $request)
    {
        abort_unless(Auth::user()->hasRole('super_admin'), 403);
        $data = $request->validate(['permissions' => ['nullable', 'array'], 'permissions.*' => ['array'], 'permissions.*.*' => ['integer', 'exists:permissions,id']]);
        foreach (Role::all() as $role) {
            $role->permissions()->sync($data['permissions'][$role->id] ?? []);
        }
        return redirect()->route('admin.permissions')->with('status', 'Role permissions updated.');
    }

    public function deleteMedia(int $id)
    {
        $this->definition('authors');
        $media = Media::findOrFail($id);
        Storage::disk('public')->delete(Str::after($media->filepath, 'storage/'));
        $media->delete();
        return redirect()->route('admin.media')->with('status', 'Media deleted.');
    }

    private function validatedData(Request $request, array $definition, string $resource, bool $updating): array
    {
        $rules = [];
        foreach ($definition['fields'] as $field) {
            $name = $field['name'];
            if ($field['type'] === 'checkbox') {
                $rules[$name] = ['sometimes', 'boolean'];
                continue;
            }
            if ($field['type'] === 'image') {
                $rules[$name] = ['nullable', 'string', 'max:2048'];
                $rules[$name.'_file'] = ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];
                continue;
            }
            if ($resource === 'users' && $name === 'password') {
                $rules[$name] = [$updating ? 'nullable' : 'required', 'string', 'min:14'];
                continue;
            }
            if ($resource === 'social-links' && $name === 'url') {
                $rules[$name] = [
                    'required',
                    'string',
                    'max:2048',
                    'url',
                    function (string $attribute, mixed $value, \Closure $fail): void {
                        $scheme = strtolower((string) parse_url((string) $value, PHP_URL_SCHEME));
                        if (!in_array($scheme, ['http', 'https'], true)) {
                            $fail('The '.$attribute.' must use an http or https URL.');
                        }
                    },
                ];
                continue;
            }
            if ($resource === 'social-links' && $name === 'order_index') {
                $rules[$name] = ['nullable', 'integer', 'min:0'];
                continue;
            }

            if ($field['type'] === 'taxonomy') {
                $rules['category_ids'] = ['nullable', 'array'];
                $rules['category_ids.*'] = ['integer', 'exists:categories,id'];
                $rules['sub_category_ids'] = ['nullable', 'array'];
                $rules['sub_category_ids.*'] = ['integer', 'exists:sub_categories,id'];
                continue;
            }

            $required = !empty($field['required']) && !($updating && $resource === 'users' && $name === 'password');
            $rules[$name] = [$required ? 'required' : 'nullable'];
            if ($field['type'] === 'select') {
                $rules[$name][] = 'in:'.implode(',', array_keys($field['options']));
            } elseif ($name === 'email') {
                $rules[$name][] = 'email';
                $rules[$name][] = 'max:255';
                if (in_array($resource, ['users', 'authors', 'reporters'], true)) {
                    $table = $resource === 'users' ? 'users' : $resource;
                    $rules[$name][] = Rule::unique($table, 'email')->ignore($updating ? $request->route('id') : null);
                }
            } elseif ($field['type'] === 'datetime-local') {
                $rules[$name][] = 'date';
            } else {
                $rules[$name][] = 'string';
                $max = $field['max'] ?? ($field['type'] === 'textarea' ? 50000 : 2048);
                $rules[$name][] = 'max:'.$max;
            }
        }
        $data = $request->validate($rules);

        foreach ($definition['fields'] as $field) {
            $name = $field['name'];
            if ($field['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($field['type'] === 'image') {
                if ($request->hasFile($name.'_file')) {
                    $file = $request->file($name.'_file');
                    $path = $file->store('uploads', 'public');
                    $data[$name] = asset('storage/'.$path);
                    if (in_array($resource, ['news', 'videos'], true)) {
                        $data['thumbnail'] = $data[$name];
                    }

                    $mirrorDir = public_path('storage/uploads');
                    if (!is_dir($mirrorDir)) {
                        @mkdir($mirrorDir, 0755, true);
                    }
                    $sourcePath = storage_path('app/public/'.$path);
                    if (file_exists($sourcePath)) {
                        @copy($sourcePath, $mirrorDir.'/'.basename($path));
                    }

                    Media::create([
                        'filename' => $file->getClientOriginalName(),
                        'filepath' => 'storage/'.$path,
                        'filetype' => $file->getClientOriginalExtension(),
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'folder_name' => 'uploads',
                    ]);
                } elseif (!empty($data[$name])) {
                    if (in_array($resource, ['news', 'videos'], true)) {
                        $data['thumbnail'] = $data[$name];
                    }
                }

                if ($request->boolean('remove_'.$name)) {
                    $data[$name] = null;
                    if (in_array($resource, ['news', 'videos'], true)) {
                        $data['thumbnail'] = null;
                    }
                }

                if ($updating && !$request->hasFile($name.'_file') && empty($request->input($name)) && !$request->boolean('remove_'.$name)) {
                    unset($data[$name]);
                }

                unset($data[$name.'_file']);
            }
        }

        if (in_array($resource, ['menus', 'seo'], true) && isset($data[$resource === 'menus' ? 'items' : 'additional_tags'])) {
            $key = $resource === 'menus' ? 'items' : 'additional_tags';
            $decoded = json_decode($data[$key], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                abort(422, ucfirst($key).' must contain valid JSON.');
            }
            $data[$key] = $decoded;
        }

        if (in_array($resource, ['news', 'videos'], true)) {
            if (($data['status'] ?? null) === 'published' && empty($data['publish_date'])) {
                $data['publish_date'] = now();
            }
        }

        if (in_array($resource, ['news', 'videos'], true) && isset($data['full_content'])) {
            $data['full_content'] = \App\Support\HtmlSanitizer::clean($data['full_content']);
            if (\App\Support\HtmlSanitizer::isEmpty($data['full_content'])) {
                throw ValidationException::withMessages(['full_content' => 'Article content is required.']);
            }
        }

        if (in_array($resource, ['news', 'videos'], true)) {
            $this->prepareTaxonomy($data);
        }

        if (isset($data['title']) && in_array($resource, ['news', 'videos'], true)) {
            $baseSlug = !empty($data['slug'])
                ? \App\Helpers\PortalLang::slugify($data['slug'])
                : \App\Helpers\PortalLang::slugify($data['title']);
            $data['slug'] = $baseSlug . '-' . Str::lower(Str::random(5));
        }

        if(in_array($resource, ['news', 'videos'], true) && isset($data['title'])) {
            if($updating) {
                // The web address is created once and never changes when a story is edited
                unset($data['slug']);
            } else {
                $data['slug'] = $this->uniqueNewsSlug($data['title']);
            }
        }
        if ($resource === 'social-links') {
            $data['order_index'] = (int) ($data['order_index'] ?? 0);
        }
        if ($resource === 'comments') {
            return ['status' => $data['status']];
        }
        return $data;
    }

    /**
     * Clean web address from the title. A number is added only if that address is already taken.
     */
    private function uniqueNewsSlug(string $title): string
    {
        $base = \App\Helpers\PortalLang::slugify($title);
        $base = trim(mb_substr($base, 0, 100, 'UTF-8'), '-');
        if ($base === '') {
            $base = 'news-' . date('YmdHis');
        }

        $slug = $base;
        $i = 2;
        while (News::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /** A scheduled article needs a future publish date. One that is already scheduled may keep its date. */
    private function checkSchedule(array $data, ?News $record = null): void
    {
        if (($data['status'] ?? null) !== 'scheduled') {
            return;
        }
        if (empty($data['publish_date'])) {
            throw ValidationException::withMessages(['publish_date' => 'Please choose a publish date for a scheduled article.']);
        }

        $date = \Illuminate\Support\Carbon::parse($data['publish_date']);
        $sameDate = $record?->status === 'scheduled' && $record->publish_date?->format('Y-m-d H:i') === $date->format('Y-m-d H:i');
        if (!$date->isFuture() && !$sameDate) {
            throw ValidationException::withMessages(['publish_date' => 'The publish date of a scheduled article must be in the future (India time).']);
        }
    }

    private function flushNewsCache(string $resource): void
    {
        if ($resource === 'social-links') {
            Cache::forget('portal_social_links');
        }
        if (in_array($resource, ['news', 'categories', 'videos'], true)) {
            foreach (['en', 'hi'] as $language) {
                Cache::forget("homepage_{$language}");
            }
        }
    }

    /**
     * Normalise the category/division choices:
     * - the primary category is always part of the list
     * - every division must belong to one of the chosen categories
     * - the primary division is the first one inside the primary category
     */
    private function prepareTaxonomy(array &$data): void
    {
        $primary = (int) ($data['category_id'] ?? 0);

        $cats = collect($data['category_ids'] ?? [])->map(fn ($v) => (int) $v)->push($primary)->filter()->unique()->values();
        $subs = collect($data['sub_category_ids'] ?? [])->map(fn ($v) => (int) $v)->filter()->unique()->values();

        $primarySub = null;
        if ($subs->isNotEmpty()) {
            $subModels = SubCategory::whereIn('id', $subs)->get(['id', 'category_id']);
            if ($subModels->contains(fn ($s) => !$cats->contains($s->category_id))) {
                throw ValidationException::withMessages([
                    'sub_category_ids' => 'Each division must belong to one of the selected categories.',
                ]);
            }
            $primarySub = $subModels->firstWhere('category_id', $primary) ?? $subModels->first();
        }

        $data['category_ids'] = $cats->all();
        $data['sub_category_ids'] = $subs->all();
        $data['sub_category_id'] = $primarySub?->id;
    }
}