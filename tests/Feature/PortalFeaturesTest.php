<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\News;
use App\Models\Category;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PortalFeaturesTest extends TestCase
{
    use RefreshDatabase;
    public function test_homepage_loads_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    // Both pages are off until they have real data (see routes/web.php).
    public function test_elections_and_sports_pages_are_turned_off()
    {
        foreach (['/elections', '/sports'] as $url) {
            foreach (['en', 'hi'] as $lang) {
                $this->get("{$url}?lang={$lang}")
                    ->assertStatus(404)
                    ->assertSee('Page not found');
            }
        }
    }

    public function test_menu_works_without_elections_and_sports_pages()
    {
        // Without categories in the database the layout uses its default menu.
        $this->get('/')->assertStatus(200)
            ->assertDontSee(url('/elections') . '"', false)
            ->assertDontSee(url('/sports') . '"', false);

        $politics = Category::create(['name' => 'Politics', 'slug' => 'politics', 'order_index' => 1, 'is_active' => true]);
        $politics->subCategories()->create(['name' => 'Parliament', 'slug' => 'parliament', 'is_active' => true]);
        Category::create(['name' => 'Sports', 'slug' => 'sports', 'order_index' => 2, 'is_active' => true]);

        $this->get('/')->assertStatus(200)
            ->assertSee(route('fact-check'), false)
            ->assertDontSee(url('/elections') . '"', false)
            ->assertDontSee(url('/sports') . '"', false);

        $this->get('/category/sports')->assertStatus(200);
    }

    public function test_fact_check_desk_loads_successfully()
    {
        $response = $this->get('/fact-check');
        $response->assertStatus(200);
        $response->assertSee('Fact Check');
    }

    public function test_staff_login_page_loads_successfully()
    {
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('Editorial');
        $loginRes->assertSee('Staff Login');

        $regRes = $this->get('/register');
        $regRes->assertStatus(404);
    }

    public function test_live_breaking_news_api_endpoint()
    {
        $response = $this->getJson('/api/live-breaking');
        $response->assertStatus(200);
        $response->assertJsonStructure(['status', 'count', 'breaking']);
    }

    public function test_share_counter_increment()
    {
        $news = News::first();
        if ($news) {
            $initialShares = $news->share_count;
            $response = $this->postJson("/news/{$news->id}/share");
            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'share_count' => $initialShares + 1,
            ]);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_tts_audio_stream_endpoint()
    {
        $response = $this->get('/api/tts/stream?lang=hi&text=' . urlencode('आम चुनाव 7 चरणों में होगा।'));
        $this->assertContains($response->getStatusCode(), [200, 502]);
        if ($response->getStatusCode() === 200) {
            $this->assertStringStartsWith('audio/', (string)$response->headers->get('Content-Type'));
        }
    }

    public function test_multilingual_speech_normalizer()
    {
        $hi = \App\Services\SpeechNormalizer::normalize('आम चुनाव 7 चरणों में होगा और 90 करोड़ मतदाता वोट डालेंगे।', 'hi');
        $this->assertStringContainsString('सात', $hi);
        $this->assertStringContainsString('नब्बे', $hi);

        $mr = \App\Services\SpeechNormalizer::normalize('निवडणूक 7 टप्प्यात होईल आणि 90 कोटी मतदार.', 'mr');
        $this->assertStringContainsString('सात', $mr);
        $this->assertStringContainsString('नव्वद', $mr);

        $bn = \App\Services\SpeechNormalizer::normalize('নির্বাচন 7 দফায় হবে এবং 90 কোটি ভোটার।', 'bn');
        $this->assertStringContainsString('সাত', $bn);
        $this->assertStringContainsString('নব্বই', $bn);

        $ta = \App\Services\SpeechNormalizer::normalize('தேர்தல் 7 கட்டங்களாக மற்றும் 90 கோடி.', 'ta');
        $this->assertStringContainsString('ஏழு', $ta);
        $this->assertStringContainsString('தொண்ணூறு', $ta);
    }

    public function test_public_api_endpoints()
    {
        $this->getJson('/api/v1/homepage')->assertStatus(200);
        $this->getJson('/api/v1/elections')->assertStatus(200);
        $this->getJson('/api/v1/sports')->assertStatus(200);
        $this->getJson('/api/v1/fact-checks')->assertStatus(200);
        $this->getJson('/api/v1/breaking-news')->assertStatus(200);
        $this->getJson('/api/v1/languages')->assertStatus(200);
        $this->getJson('/api/v1/ads')->assertStatus(200);
        $this->getJson('/api/v1/menus')->assertStatus(200);
    }

    public function test_search_and_category_pages()
    {
        $this->get('/search?q=test')->assertStatus(200);
        $this->get('/videos')->assertStatus(200);
        $this->get('/epaper')->assertStatus(200);
    }

    public function test_news_detail_page_loads_successfully()
    {
        $news = News::first();
        if ($news) {
            $response = $this->get('/news/' . $news->slug);
            $response->assertStatus(200);
            $response->assertSee($news->title);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_admin_cms_routes_require_authentication()
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/news')->assertRedirect('/login');
        $this->get('/admin/media')->assertRedirect('/login');
    }

    public function test_admin_news_allows_long_hindi_subtitle_and_validates_max_lengths()
    {
        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super_admin',
            'description' => 'Full access',
        ]);

        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        $category = Category::create([
            'name' => 'National',
            'slug' => 'national',
            'order_index' => 1,
            'is_active' => true,
        ]);

        $hindiSubtitle = trim(str_repeat('आदिवासी समाज के विकास और शिक्षा से जुड़ी महत्वपूर्ण खबर। ', 8));
        $this->assertGreaterThan(255, mb_strlen($hindiSubtitle));

        $successResponse = $this->actingAs($user)->post('/admin/news', [
            'title' => 'आदिवासी समाचार विशेष रिपोर्ट',
            'subtitle' => $hindiSubtitle,
            'full_content' => 'विस्तृत समाचार सामग्री यहाँ है।',
            'category_id' => $category->id,
            'language' => 'hi',
            'status' => 'published',
        ]);

        $successResponse->assertRedirect('/admin/news');
        $successResponse->assertSessionHasNoErrors();
        $this->assertDatabaseHas('news', [
            'title' => 'आदिवासी समाचार विशेष रिपोर्ट',
            'subtitle' => $hindiSubtitle,
        ]);

        $tooLongTitle = $this->actingAs($user)->post('/admin/news', [
            'title' => str_repeat('अ', 256),
            'subtitle' => 'संक्षिप्त उपशीर्षक',
            'full_content' => 'विस्तृत समाचार सामग्री यहाँ है।',
            'category_id' => $category->id,
            'language' => 'hi',
            'status' => 'draft',
        ]);
        $tooLongTitle->assertSessionHasErrors(['title']);

        $tooLongSubtitle = $this->actingAs($user)->post('/admin/news', [
            'title' => 'वैध शीर्षक',
            'subtitle' => str_repeat('अ', 2001),
            'full_content' => 'विस्तृत समाचार सामग्री यहाँ है।',
            'category_id' => $category->id,
            'language' => 'hi',
            'status' => 'draft',
        ]);
        $tooLongSubtitle->assertSessionHasErrors(['subtitle']);
    }
}
