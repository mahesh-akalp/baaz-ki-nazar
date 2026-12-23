<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SocialLink;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SocialLinksCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreAccessSeeder::class);
    }

    private function createUserWithRole(string $roleSlug): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        return $user;
    }

    public function test_role_permissions_for_social_links(): void
    {
        foreach (['editor', 'admin', 'super_admin'] as $allowedRole) {
            $user = $this->createUserWithRole($allowedRole);
            $this->actingAs($user)
                ->get('/admin/social-links')
                ->assertStatus(200);
        }

        $reporter = $this->createUserWithRole('reporter');
        $this->actingAs($reporter)
            ->get('/admin/social-links')
            ->assertStatus(403);

        $this->actingAs($reporter)
            ->post('/admin/social-links', [
                'platform' => 'telegram',
                'name' => 'Telegram',
                'url' => 'https://t.me/adivasisamachar',
                'order_index' => 5,
                'is_active' => '1',
            ])
            ->assertStatus(403);
    }

    public function test_crud_for_social_links_in_admin_cms(): void
    {
        $admin = $this->createUserWithRole('admin');

        // Create
        $createResponse = $this->actingAs($admin)->post('/admin/social-links', [
            'platform' => 'telegram',
            'name' => 'Telegram Channel',
            'url' => 'https://t.me/adivasisamachar',
            'order_index' => 5,
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect('/admin/social-links');
        $createResponse->assertSessionHasNoErrors();

        $link = SocialLink::where('url', 'https://t.me/adivasisamachar')->first();
        $this->assertNotNull($link);
        $this->assertSame('telegram', $link->platform);
        $this->assertSame('Telegram Channel', $link->name);
        $this->assertSame(5, $link->order_index);
        $this->assertTrue($link->is_active);

        // Read
        $this->actingAs($admin)
            ->get('/admin/social-links')
            ->assertStatus(200)
            ->assertSee('Telegram Channel');

        // Update
        $updateResponse = $this->actingAs($admin)->put("/admin/social-links/{$link->id}", [
            'platform' => 'whatsapp',
            'name' => 'WhatsApp Channel',
            'url' => 'https://whatsapp.com/channel/adivasi',
            'order_index' => 6,
            'is_active' => '0',
        ]);

        $updateResponse->assertRedirect('/admin/social-links');
        $updateResponse->assertSessionHasNoErrors();

        $link->refresh();
        $this->assertSame('whatsapp', $link->platform);
        $this->assertSame('WhatsApp Channel', $link->name);
        $this->assertSame('https://whatsapp.com/channel/adivasi', $link->url);
        $this->assertSame(6, $link->order_index);
        $this->assertFalse($link->is_active);

        // Delete
        $deleteResponse = $this->actingAs($admin)->delete("/admin/social-links/{$link->id}");
        $deleteResponse->assertRedirect('/admin/social-links');
        $this->assertDatabaseMissing('social_links', ['id' => $link->id]);
    }

    public function test_invalid_url_is_rejected(): void
    {
        $admin = $this->createUserWithRole('admin');

        foreach ([
            'javascript:alert(1)',
            'data:text/html,<script>alert(1)</script>',
            'ftp://example.com/file',
            'not-a-valid-url',
        ] as $invalidUrl) {
            $response = $this->actingAs($admin)->post('/admin/social-links', [
                'platform' => 'other',
                'name' => 'Bad Link',
                'url' => $invalidUrl,
                'order_index' => 1,
                'is_active' => '1',
            ]);

            $response->assertSessionHasErrors(['url']);
            $this->assertDatabaseMissing('social_links', ['url' => $invalidUrl]);
        }
    }

    public function test_active_only_rendering_on_homepage(): void
    {
        SocialLink::query()->delete();
        Cache::forget('portal_social_links');

        SocialLink::create([
            'platform' => 'instagram',
            'name' => 'Active Insta',
            'url' => 'https://instagram.com/adivasi_active',
            'order_index' => 1,
            'is_active' => true,
        ]);

        SocialLink::create([
            'platform' => 'facebook',
            'name' => 'Inactive FB',
            'url' => 'https://facebook.com/adivasi_inactive',
            'order_index' => 2,
            'is_active' => false,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('https://instagram.com/adivasi_active', false);
        $response->assertSee('Active Insta');
        $response->assertDontSee('https://facebook.com/adivasi_inactive', false);
        $response->assertDontSee('Inactive FB');
        $response->assertSee('social-links-header', false);
        $response->assertSee('footer-social', false);
    }

    public function test_social_icons_are_hidden_until_a_link_is_active(): void
    {
        // The links added by the migration start as inactive
        $this->assertGreaterThan(0, SocialLink::count());
        $this->assertSame(0, SocialLink::where('is_active', true)->count());

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('social-icon-btn', false)
            ->assertDontSee('footer-social', false);
    }
}
