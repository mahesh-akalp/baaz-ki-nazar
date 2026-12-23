<?php

namespace Tests\Feature;

use App\Models\CricketMatch;
use App\Models\ElectionResult;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoresAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_editors_and_admins_can_work_with_cricket_and_elections(): void
    {
        $this->seed(CoreAccessSeeder::class);
        $forms = [
            'cricket' => [CricketMatch::class, ['match_title' => 'Final', 'team_a' => 'IND', 'team_b' => 'AUS']],
            'elections' => [ElectionResult::class, ['election_name' => 'Test', 'party_name' => 'A', 'seats_won' => '1', 'seats_leading' => '0', 'total_seats' => '10']],
        ];

        foreach (Role::pluck('slug') as $role) {
            $user = User::factory()->create();
            $user->roles()->attach(Role::where('slug', $role)->firstOrFail()->id);
            $this->actingAs($user);
            $allowed = in_array($role, ['super_admin', 'admin', 'editor'], true);
            $menu = $this->followingRedirects()->get('/admin')->assertOk()->getContent();

            foreach ($forms as $page => [$model, $form]) {
                $entry = $model::create($form);
                $url = "/admin/{$page}";

                $this->assertSame($allowed, str_contains($menu, url($url) . '"'), "{$role} menu {$page}");
                $this->get($url)->assertStatus($allowed ? 200 : 403);
                $this->post($url, $form)->assertStatus($allowed ? 302 : 403)->assertSessionHasNoErrors();
                $this->put("{$url}/{$entry->id}", $form)->assertStatus($allowed ? 302 : 403)->assertSessionHasNoErrors();
                $this->delete("{$url}/{$entry->id}")->assertStatus($allowed ? 302 : 403);
                $this->assertSame($allowed, $model::find($entry->id) === null, "{$role} {$page}");
                $model::query()->delete();
            }
        }
    }
}
