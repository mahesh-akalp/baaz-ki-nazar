<?php

namespace Tests\Feature;

use App\Helpers\LangHelper;
use App\Helpers\PortalLang;
use App\Models\Category;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test category
        Category::create([
            'name' => 'National',
            'slug' => 'national',
            'order_index' => 1,
            'is_active' => true,
        ]);
    }

    /**
     * Test 1: Incognito / First Visit Test:
     * When any user visits the website for the first time, the entire website presents in Hindi (hi) by default.
     */
    public function test_first_visit_defaults_to_hindi(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $this->assertEquals('hi', app()->getLocale());
        $response->assertViewHas('currentLocale', 'hi');
        $this->assertEquals('hi', LangHelper::current());
        $this->assertEquals('hi', PortalLang::current());

        // Verify HTML lang attribute is 'hi'
        $response->assertSee('lang="hi"', false);
        // Verify Hindi UI text is rendered
        $response->assertSee('हिन्दी');
    }

    /**
     * Test 2: Language Switch Test:
     * Appending ?lang=en switches the locale to English and updates session.
     */
    public function test_language_switch_to_english(): void
    {
        $response = $this->get('/?lang=en');

        $response->assertStatus(200);
        $this->assertEquals('en', app()->getLocale());
        $response->assertSessionHas('app_locale', 'en');
        $response->assertSessionHas('portal_lang', 'en');
        $response->assertViewHas('currentLocale', 'en');

        // Verify HTML lang attribute is 'en'
        $response->assertSee('lang="en"', false);
    }

    /**
     * Test 3: Session Persistence Test:
     * Navigating to internal routes without ?lang= maintains the previously selected language.
     */
    public function test_session_persistence_across_page_visits(): void
    {
        // First visit with English selection
        $this->get('/?lang=en')->assertSessionHas('app_locale', 'en');

        // Subsequent visits without ?lang= parameter
        $subsequentResponse = $this->withSession(['app_locale' => 'en'])->get('/search?q=news');

        $subsequentResponse->assertStatus(200);
        $this->assertEquals('en', app()->getLocale());
        $subsequentResponse->assertViewHas('currentLocale', 'en');
    }

    /**
     * Test 4: Switching back to Hindi:
     * Appending ?lang=hi updates session back to Hindi.
     */
    public function test_switch_back_to_hindi(): void
    {
        $this->withSession(['app_locale' => 'en'])
            ->get('/?lang=hi')
            ->assertStatus(200)
            ->assertSessionHas('app_locale', 'hi');

        $this->assertEquals('hi', app()->getLocale());
    }

    /**
     * Test 5: Fallback Content Test:
     * If an article only exists in Hindi and an English user visits, the application displays
     * the content safely with graceful fallback without throwing 404.
     */
    public function test_database_content_filtering_with_graceful_fallback(): void
    {
        $category = Category::first();

        // Create an article only in Hindi
        $hindiNews = News::create([
            'title' => 'हिंदी समाचार शीर्षक',
            'slug' => 'hindi-exclusive-news',
            'short_description' => 'यह केवल हिंदी में उपलब्ध समाचार है।',
            'full_content' => 'विस्तृत हिंदी समाचार सामग्री।',
            'category_id' => $category->id,
            'language' => 'hi',
            'status' => 'published',
            'publish_date' => now()->subHour(),
        ]);

        // English user visits homepage - should display the fallback article safely
        $responseEn = $this->withSession(['app_locale' => 'en'])->get('/');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('हिंदी समाचार शीर्षक');

        // English user visits news detail directly - must not throw 404
        $detailResponse = $this->withSession(['app_locale' => 'en'])->get('/news/hindi-exclusive-news');
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('हिंदी समाचार शीर्षक');
    }

    /**
     * Test 6: LangHelper Dictionary & Translation Method.
     */
    public function test_lang_helper_translations(): void
    {
        $this->assertEquals('दलित समाचार', LangHelper::t('brand_name', 'hi'));
        $this->assertEquals('DALIT SAMACHAR', LangHelper::t('brand_name', 'en'));
        $this->assertEquals('सत्य • निष्ठा • स्वतंत्रता', LangHelper::t('tagline', 'hi'));
        $this->assertEquals('The Voice of the Marginalized', LangHelper::t('tagline', 'en'));
        $this->assertEquals('पूरा पढ़ें', LangHelper::t('read_more', 'hi'));
        $this->assertEquals('Read More', LangHelper::t('read_more', 'en'));

        // Test fallback for missing key
        $this->assertEquals('Custom Default', LangHelper::t('non_existent_key', 'hi', 'Custom Default'));
    }
}
