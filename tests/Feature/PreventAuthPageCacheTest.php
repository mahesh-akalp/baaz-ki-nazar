<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreventAuthPageCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_page_responses_are_marked_non_cacheable(): void
    {
        $user = User::factory()->create(['name' => 'John Editor']);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-LiteSpeed-Cache-Control', 'no-cache');
        $response->assertHeader('Pragma', 'no-cache');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('Cookie', (string) $response->headers->get('Vary'));
    }

    public function test_guest_page_responses_include_vary_cookie_without_no_store(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeaderMissing('X-LiteSpeed-Cache-Control');
        $this->assertStringContainsString('Cookie', (string) $response->headers->get('Vary'));
    }
}
