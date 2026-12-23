<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\News;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NewsRoleTest extends TestCase
{
    use RefreshDatabase;

    // role => [opens the news page, sees everyone's news, publishes, deletes]
    private const ROLES = [
        'super_admin' => [true, true, true, true],
        'admin' => [true, true, true, true],
        'editor' => [true, true, true, true],
        'sub_editor' => [true, true, false, false],
        'reporter' => [true, false, false, false],
        'content_writer' => [true, false, false, false],
        'guest_author' => [true, false, false, false],
        'seo_manager' => [false, false, false, false],
        'advertisement_manager' => [false, false, false, false],
        'moderator' => [false, false, false, false],
    ];

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreAccessSeeder::class);
        $this->category = Category::create(['name' => 'National', 'slug' => 'national', 'is_active' => true]);
    }

    private function staff(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('slug', $role)->firstOrFail()->id);

        return $user->fresh();
    }

    private function article(?User $creator, string $status = 'draft'): News
    {
        $news = new News($this->form(['status' => $status]) + ['slug' => 'story-' . uniqid()]);
        $news->created_by = $creator?->id;
        $news->save();

        return $news;
    }

    private function form(array $changes = []): array
    {
        return $changes + [
            'title' => 'Story ' . uniqid(),
            'full_content' => 'Text',
            'category_id' => $this->category->id,
            'language' => 'en',
            'status' => 'draft',
            'video_url' => 'https://example.com/video',
        ];
    }

    public function test_every_built_in_role_is_covered(): void
    {
        $this->assertEqualsCanonicalizing(Role::pluck('slug')->all(), array_keys(self::ROLES));
    }

    public function test_each_role_sees_and_edits_the_right_news(): void
    {
        foreach (self::ROLES as $role => [$opens, $seesAll]) {
            foreach (['news', 'videos'] as $page) {
                $user = $this->staff($role);
                News::query()->delete(); // The list shows 20 per page, so start each round empty.
                $old = $this->article(null);
                $other = $this->article($this->staff('reporter'));
                $this->actingAs($user);

                if (!$opens) {
                    $this->get("/admin/{$page}")->assertForbidden();
                    $this->post("/admin/{$page}", $this->form())->assertForbidden();
                    $this->put("/admin/{$page}/{$other->id}", $this->form())->assertForbidden();
                    $this->delete("/admin/{$page}/{$other->id}")->assertForbidden();
                    continue;
                }

                $own = $this->form();
                $this->post("/admin/{$page}", $own)->assertSessionHasNoErrors()->assertRedirect("/admin/{$page}");
                $ownNews = News::where('title', $own['title'])->firstOrFail();
                $this->assertSame($user->id, $ownNews->created_by, $role);

                $list = $this->get("/admin/{$page}")->assertOk()->assertSee($ownNews->title);
                foreach ([$old, $other] as $news) {
                    $seesAll ? $list->assertSee($news->title) : $list->assertDontSee($news->title);

                    $title = 'Changed ' . uniqid();
                    $response = $this->put("/admin/{$page}/{$news->id}", $this->form(['title' => $title]));
                    $seesAll ? $response->assertSessionHasNoErrors()->assertRedirect("/admin/{$page}") : $response->assertNotFound();
                    $this->assertSame($seesAll, $news->fresh()->title === $title, $role);
                }

                $this->put("/admin/{$page}/{$ownNews->id}", $this->form(['title' => 'Mine again', 'status' => 'pending_review']))
                    ->assertSessionHasNoErrors();
                $this->assertSame(['Mine again', 'pending_review', $user->id], array_values($ownNews->fresh()->only('title', 'status', 'created_by')));
            }
        }
    }

    public function test_only_roles_that_publish_can_publish_schedule_or_archive(): void
    {
        foreach (self::ROLES as $role => [$opens, , $publishes]) {
            if (!$opens) {
                continue;
            }
            $user = $this->staff($role);
            $this->actingAs($user);

            foreach (['news' => ['published', 'scheduled', 'archived'], 'videos' => ['published']] as $page => $statuses) {
                foreach ($statuses as $status) {
                    $own = $this->article($user);
                    $date = $status === 'scheduled' ? ['publish_date' => now()->addDay()->format('Y-m-d\TH:i')] : [];
                    $new = $this->form(['status' => $status] + $date);
                    $update = $this->put("/admin/{$page}/{$own->id}", $this->form(['status' => $status] + $date));
                    $create = $this->post("/admin/{$page}", $new);

                    if ($publishes) {
                        $update->assertSessionHasNoErrors();
                        $create->assertSessionHasNoErrors();
                    } else {
                        $update->assertSessionHasErrors('status');
                        $create->assertSessionHasErrors('status');
                    }
                    $this->assertSame($publishes ? $status : 'draft', $own->fresh()->status, $role);
                    $this->assertSame($publishes, News::where('title', $new['title'])->exists(), $role);
                }
            }
        }
    }

    public function test_live_articles_can_only_be_changed_by_roles_that_publish(): void
    {
        foreach (self::ROLES as $role => [$opens, , $publishes]) {
            if (!$opens) {
                continue;
            }
            $user = $this->staff($role);
            $this->actingAs($user);

            foreach (['published', 'scheduled', 'archived'] as $status) {
                $own = $this->article($user, $status);
                $title = 'New title ' . uniqid();
                $response = $this->put("/admin/news/{$own->id}", $this->form(['title' => $title, 'status' => 'pending_review']));

                $publishes ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('status');
                $this->assertSame($publishes ? 'pending_review' : $status, $own->fresh()->status, $role);
                $this->assertSame($publishes, $own->fresh()->title === $title, $role);
            }
        }
    }

    public function test_only_roles_that_delete_can_delete(): void
    {
        foreach (self::ROLES as $role => [$opens, , , $deletes]) {
            if (!$opens) {
                continue;
            }
            $user = $this->staff($role);
            $this->actingAs($user);

            foreach (['news', 'videos'] as $page) {
                $own = $this->article($user);
                $html = $this->get("/admin/{$page}")->getContent();
                $this->assertSame($deletes, str_contains($html, '>Delete</button>'), $role);

                $response = $this->delete("/admin/{$page}/{$own->id}");
                $deletes ? $response->assertRedirect("/admin/{$page}") : $response->assertForbidden();
                $this->assertSame($deletes, News::find($own->id) === null, $role);
            }
        }
    }

    public function test_publish_date_is_set_when_an_editor_publishes(): void
    {
        $this->actingAs($this->staff('reporter'));
        $form = $this->form(['status' => 'pending_review', 'publish_date' => '2020-01-01T10:00']);
        $this->post('/admin/news', $form);
        $news = News::where('title', $form['title'])->firstOrFail();
        $this->assertNull($news->publish_date);

        $this->actingAs($this->staff('editor'))
            ->put("/admin/news/{$news->id}", $this->form(['status' => 'published', 'publish_date' => '']))
            ->assertSessionHasNoErrors();
        $this->assertTrue($news->fresh()->publish_date->isToday());
    }

    public function test_admin_api_is_only_for_super_admins(): void
    {
        $this->getJson('/api/v1/admin/users')->assertUnauthorized();

        foreach (array_keys(self::ROLES) as $role) {
            Sanctum::actingAs($this->staff($role));
            $allowed = $role === 'super_admin';

            $this->getJson('/api/v1/admin/users')->assertStatus($allowed ? 200 : 403);
            $this->postJson('/api/v1/admin/users', [
                'name' => 'New', 'email' => "{$role}@example.com", 'password' => 'long-password-1', 'role' => 'super_admin',
            ])->assertStatus($allowed ? 201 : 403);
            $this->assertSame($allowed, User::where('email', "{$role}@example.com")->exists(), $role);
        }

        Sanctum::actingAs(tap($this->staff('super_admin'))->update(['is_active' => false]));
        $this->getJson('/api/v1/admin/users')->assertForbidden();
    }

    public function test_every_admin_api_route_has_the_check(): void
    {
        $routes = collect(app('router')->getRoutes()->getRoutes())->filter(fn ($route) => str_starts_with($route->uri(), 'api/v1/admin'));

        $this->assertGreaterThan(50, $routes->count());
        foreach ($routes as $route) {
            $this->assertContains(\App\Http\Middleware\EnsureSuperAdmin::class, $route->gatherMiddleware(), $route->uri());
        }
    }

    public function test_creator_is_not_in_the_public_api(): void
    {
        $news = $this->article($this->staff('reporter'), 'published');
        $this->getJson("/api/v1/news/detail/{$news->slug}")->assertOk()->assertDontSee('created_by');
    }
}
