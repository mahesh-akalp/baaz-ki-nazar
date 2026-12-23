<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\Comment;
use App\Models\News;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContactDetailsTest extends TestCase
{
    use RefreshDatabase;

    private const PRIVATE = ['staff-author@example.com', '9000000001', 'staff-reporter@example.com', '9000000002', 'login@example.com', 'reader@example.com', '10.9.8.7'];

    public function test_no_public_page_or_api_shows_contact_details(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com']);
        $author = Author::create(['user_id' => $user->id, 'name' => 'Asha Author', 'designation' => 'Editor', 'email' => 'staff-author@example.com', 'mobile' => '9000000001']);
        $reporter = Reporter::create(['name' => 'Ravi Reporter', 'state' => 'MP', 'email' => 'staff-reporter@example.com', 'contact' => '9000000002']);
        $category = Category::create(['name' => 'Sports', 'slug' => 'sports', 'is_active' => true]);
        $news = News::create([
            'title' => 'Match story', 'slug' => 'match-story', 'short_description' => 'Summary', 'full_content' => 'Text', 'category_id' => $category->id, 'author_id' => $author->id,
            'reporter_id' => $reporter->id, 'language' => 'en', 'status' => 'published', 'publish_date' => now()->subHour(),
            'is_breaking' => true, 'is_featured' => true, 'is_trending' => true, 'is_exclusive' => true, 'is_fact_check' => true,
            'video_url' => 'https://example.com/v',
        ]);
        $comment = ['news_id' => $news->id, 'user_id' => $user->id, 'name' => 'Reader', 'email' => 'reader@example.com', 'comment' => 'Nice', 'status' => 'approved', 'ip_address' => '10.9.8.7'];
        $parent = Comment::create($comment);
        Comment::create(['parent_id' => $parent->id] + $comment);

        $withAuthor = [
            '/api/v1/authors', "/api/v1/authors/{$author->id}", '/api/v1/homepage?lang=en', '/api/v1/news/detail/match-story',
            '/api/v1/category/sports?lang=en', '/api/v1/videos?lang=en', '/api/v1/search?q=match&lang=en', '/api/v1/fact-checks?lang=en', '/api/v1/sports',
        ];
        $other = [
            '/api/v1/reporters', '/api/v1/breaking-news?lang=en', '/api/live-breaking', '/api/v1/sitemap.xml',
            '/', '/news/match-story', '/category/sports', '/videos', '/fact-check', '/search?q=match', "/author/{$author->id}",
        ];

        foreach (array_merge($withAuthor, $other) as $url) {
            $response = $this->get($url)->assertOk();
            foreach (self::PRIVATE as $private) {
                $this->assertStringNotContainsString($private, $response->getContent(), $url);
            }
            if (in_array($url, $withAuthor, true)) {
                $this->assertStringContainsString('Asha Author', $response->getContent(), $url);
            }
        }

        $this->assertSame(['id', 'name', 'designation', 'profile_photo', 'biography', 'social_links'], array_keys($this->getJson('/api/v1/authors')->json(0)));
        $this->assertSame(['id', 'name', 'state', 'district', 'photo'], array_keys($this->getJson('/api/v1/reporters')->json(0)));
        $this->getJson('/api/v1/news/detail/match-story')
            ->assertJsonPath('comments.0.name', 'Reader')
            ->assertJsonPath('comments.0.replies.0.comment', 'Nice');

        $posted = $this->postJson("/api/v1/news/{$news->id}/comments", ['name' => 'Reader', 'email' => 'reader@example.com', 'comment' => 'Hi'])->assertCreated();
        $this->assertStringNotContainsString('reader@example.com', $posted->getContent());
        $this->assertArrayNotHasKey('ip_address', $posted->json('comment'));

        // Super Admins still need the email and status to moderate comments.
        $this->seed(\Database\Seeders\CoreAccessSeeder::class);
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach(\App\Models\Role::where('slug', 'super_admin')->value('id'));
        $this->actingAs($admin->fresh(), 'sanctum')->getJson('/api/v1/admin/comments?status=approved')->assertOk()
            ->assertJsonPath('data.0.email', 'reader@example.com')->assertJsonPath('data.0.status', 'approved')->assertJsonPath('data.0.news.slug', 'match-story');
    }
}
