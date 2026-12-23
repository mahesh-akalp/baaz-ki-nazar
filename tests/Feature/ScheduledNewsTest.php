<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\News;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduledNewsTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreAccessSeeder::class);
        $this->travelTo(now()->setDateTime(2026, 12, 23, 10, 0));
        $this->category = Category::create(['name' => 'Sports', 'slug' => 'sports', 'is_active' => true]);
    }

    private function logInAs(string $role): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('slug', $role)->firstOrFail()->id);
        $this->actingAs($user);
    }

    private function form(array $changes = []): array
    {
        return $changes + ['title' => 'Later match', 'short_description' => 'Summary', 'full_content' => 'Text', 'category_id' => $this->category->id, 'language' => 'en', 'status' => 'scheduled'];
    }

    public function test_scheduled_article_goes_live_everywhere_at_its_publish_date(): void
    {
        $author = Author::create(['name' => 'Asha', 'email' => 'asha@example.com']);
        News::create($this->form([
            'slug' => 'later-match', 'author_id' => $author->id, 'publish_date' => now()->addMinutes(3), 'video_url' => 'https://example.com/v',
            'is_breaking' => true, 'is_featured' => true, 'is_trending' => true, 'is_exclusive' => true, 'is_fact_check' => true,
        ]));

        $lists = [
            '/', '/category/sports', '/videos', '/fact-check', '/search?q=match', "/author/{$author->id}", '/api/live-breaking',
            '/api/v1/homepage?lang=en', '/api/v1/category/sports?lang=en', '/api/v1/videos?lang=en', '/api/v1/search?q=match&lang=en',
            '/api/v1/fact-checks?lang=en', '/api/v1/sports', '/api/v1/breaking-news?lang=en', "/api/v1/authors/{$author->id}", '/api/v1/sitemap.xml',
        ];
        $articles = ['/news/later-match', '/api/v1/news/detail/later-match'];

        $this->travel(179)->seconds();
        foreach ($lists as $url) {
            $this->assertStringNotContainsString('later-match', $this->get($url)->assertOk()->getContent(), $url);
        }
        foreach ($articles as $url) {
            $this->get($url)->assertNotFound();
        }

        // The homepage API was cached a second ago and must not delay the article
        $this->travel(2)->seconds();
        foreach ($lists as $url) {
            $this->assertStringContainsString('later-match', $this->get($url)->assertOk()->getContent(), $url);
        }
        foreach ($articles as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_drafts_are_never_shown_to_visitors(): void
    {
        foreach (['draft', 'pending_review', 'archived'] as $status) {
            News::create($this->form(['slug' => "hidden-{$status}", 'status' => $status, 'publish_date' => now()->subDay(), 'is_breaking' => true]));
            $this->get("/api/v1/news/detail/hidden-{$status}")->assertNotFound();
            $this->get("/news/hidden-{$status}")->assertNotFound();
        }
        News::create($this->form(['slug' => 'hidden-no-date', 'publish_date' => null, 'is_breaking' => true]));

        // The breaking news line has nothing else to show here
        foreach (['/', '/login'] as $url) {
            $this->assertStringNotContainsString('hidden-', $this->get($url)->assertOk()->getContent(), $url);
        }
    }

    public function test_scheduling_needs_a_future_date_in_india_time(): void
    {
        $this->assertSame('Asia/Kolkata', config('app.timezone'));
        $this->logInAs('editor');

        $this->post('/admin/news', $this->form())->assertSessionHasErrors('publish_date');
        $this->post('/admin/news', $this->form(['publish_date' => '2026-12-23T09:59']))->assertSessionHasErrors('publish_date');
        $this->post('/admin/news', $this->form(['publish_date' => '2026-12-23T10:00']))->assertSessionHasErrors('publish_date');
        $this->assertSame(0, News::count());

        $this->post('/admin/news', $this->form(['publish_date' => '2026-12-23T10:05']))->assertSessionHasNoErrors();
        $news = News::firstOrFail();
        $this->assertSame('2026-12-23T10:05:00+05:30', $news->publish_date->toIso8601String());
        $this->get('/admin/news')->assertDontSee('scheduled (live now)');

        // After it went live it can still be edited without choosing a new date
        $this->travel(10)->minutes();
        $this->get('/admin/news')->assertSee('scheduled (live now)');
        $this->put("/admin/news/{$news->id}", $this->form(['title' => 'Fixed typo', 'publish_date' => '2026-12-23T10:05']))->assertSessionHasNoErrors();
        $this->assertSame('Fixed typo', $news->fresh()->title);
        $this->put("/admin/news/{$news->id}", $this->form(['publish_date' => '2026-12-23T10:06']))->assertSessionHasErrors('publish_date');
    }

    public function test_roles_that_cannot_publish_cannot_schedule(): void
    {
        foreach (['sub_editor', 'reporter', 'content_writer', 'guest_author'] as $role) {
            $this->logInAs($role);
            $this->post('/admin/news', $this->form(['publish_date' => '2026-12-24T10:00']))->assertSessionHasErrors('status');
        }
        $this->assertSame(0, News::count());
    }
}
