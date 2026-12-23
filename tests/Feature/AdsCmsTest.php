<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdsCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreAccessSeeder::class);

        $user = User::factory()->create();
        $user->roles()->attach(Role::where('slug', 'super_admin')->firstOrFail()->id);
        $this->actingAs($user);
    }

    public function test_every_position_and_type_in_the_form_can_be_saved(): void
    {
        $fields = collect($this->get('/admin/ads')->assertOk()->viewData('fields'))->keyBy('name');
        $positions = $fields['position']['options'];
        $this->assertContains('In content', $positions);

        foreach (array_keys($positions) as $position) {
            foreach (array_keys($fields['type']['options']) as $type) {
                $title = "Ad {$position} {$type}";
                $this->post('/admin/ads', ['title' => $title, 'position' => $position, 'type' => $type, 'is_active' => 1])
                    ->assertSessionHasNoErrors()
                    ->assertRedirect('/admin/ads');
                $this->assertDatabaseHas('advertisements', compact('title', 'position', 'type'));
            }
        }
    }

    public function test_in_content_ad_can_be_edited(): void
    {
        $ad = Advertisement::create(['title' => 'Old', 'position' => 'article', 'type' => 'image']);

        $this->put("/admin/ads/{$ad->id}", ['title' => 'New', 'position' => 'article', 'type' => 'image'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/ads');
        $this->assertDatabaseHas('advertisements', ['id' => $ad->id, 'title' => 'New', 'position' => 'article']);
    }
}
