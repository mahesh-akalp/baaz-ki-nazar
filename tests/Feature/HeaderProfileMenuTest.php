<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderProfileMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_do_not_see_the_profile_icon(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('profile-icon-btn', false);
    }

    public function test_logged_in_staff_see_the_profile_icon_and_menu(): void
    {
        $user = User::factory()->create(['name' => 'Test Editor']);

        $this->actingAs($user)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('profile-icon-btn', false)
            ->assertSee('Test Editor')
            ->assertSee(url('/admin'), false)
            ->assertSee(route('logout'), false);
    }
}
