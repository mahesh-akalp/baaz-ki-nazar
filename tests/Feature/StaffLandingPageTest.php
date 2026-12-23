<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffLandingPageTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'staff-password-123';

    private const LANDING_PAGES = [
        'super_admin' => '/admin',
        'admin' => '/admin',
        'editor' => '/admin',
        'sub_editor' => '/admin/news',
        'reporter' => '/admin/news',
        'content_writer' => '/admin/news',
        'seo_manager' => '/admin',
        'advertisement_manager' => '/admin',
        'moderator' => '/admin',
        'guest_author' => '/admin/news',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreAccessSeeder::class);
    }

    private function staff(?string $role): User
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        if ($role) {
            $user->roles()->attach(Role::where('slug', $role)->firstOrFail()->id);
        }

        return $user;
    }

    private function logIn(User $user)
    {
        return $this->post('/login', ['email' => $user->email, 'password' => self::PASSWORD]);
    }

    public function test_every_built_in_role_is_covered(): void
    {
        $this->assertEqualsCanonicalizing(Role::pluck('slug')->all(), array_keys(self::LANDING_PAGES));
    }

    public function test_each_role_lands_on_a_page_it_can_open(): void
    {
        foreach (self::LANDING_PAGES as $role => $page) {
            $this->logIn($this->staff($role))->assertRedirect($page);
            $this->get($page)->assertOk();

            // Admin home, also used by the profile icon
            $home = $this->get('/admin');
            $page === '/admin' ? $home->assertOk()->assertSee('Editorial dashboard') : $home->assertRedirect($page);

            // Opening the login page while logged in
            $this->followingRedirects()->get('/login')->assertOk();
            $this->post('/logout');
        }
    }

    public function test_every_link_in_the_admin_pages_opens(): void
    {
        foreach (self::LANDING_PAGES as $role => $page) {
            $this->actingAs($this->staff($role));
            $html = $this->get($page)->assertOk()->getContent();

            preg_match_all('~<a class="(?:active|admin-button)?" href="([^"]+)"~', $html, $links);
            $this->assertNotEmpty($links[1]);
            foreach (array_unique($links[1]) as $link) {
                $this->assertSame(200, $this->get($link)->getStatusCode(), "{$role}: {$link}");
            }

            $seesDashboard = str_contains($html, '>Dashboard</a>');
            $this->assertSame($page === '/admin', $seesDashboard, "Dashboard link for {$role}");
        }
    }

    public function test_page_asked_for_before_login_is_used_only_if_allowed(): void
    {
        $reporter = $this->staff('reporter');

        $this->get('/admin/users')->assertRedirect('/login');
        $this->logIn($reporter)->assertRedirect('/admin/news');
        $this->post('/logout');

        $this->get('/admin/videos')->assertRedirect('/login');
        $this->logIn($reporter)->assertRedirect('/admin/videos');

        $this->get('/admin/users')->assertForbidden();
    }

    public function test_staff_without_a_role_get_a_clear_page(): void
    {
        $this->logIn($this->staff(null))->assertRedirect('/admin');
        $this->get('/admin')
            ->assertForbidden()
            ->assertSee('Your account has no admin pages yet')
            ->assertSee(route('logout'), false)
            ->assertDontSee('>Dashboard</a>', false);
    }
}
