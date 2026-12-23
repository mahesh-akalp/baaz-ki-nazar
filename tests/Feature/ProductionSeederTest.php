<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Page;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SeoSetting;
use App\Models\SubCategory;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductionSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.admin.name' => 'Site Admin',
            'portal.admin.email' => 'owner@example.test',
            'portal.admin.password' => 'first-run-password',
        ]);
        $this->seed(ProductionSeeder::class);
    }

    private function permissionSlugs(string $role): array
    {
        return Role::where('slug', $role)->firstOrFail()->permissions()->orderBy('slug')->pluck('slug')->all();
    }

    public function test_first_run_creates_the_required_data(): void
    {
        $this->assertSame(13, Category::count());
        $this->assertSame(15, SubCategory::count());
        $this->assertSame(10, Role::count());
        $this->assertCount(10, $this->permissionSlugs('super_admin'));
        $this->assertSame(['create_news', 'edit_news'], $this->permissionSlugs('reporter'));

        $admin = User::where('email', 'owner@example.test')->firstOrFail();
        $this->assertTrue($admin->hasRole('super_admin'));
        $this->assertTrue(Hash::check('first-run-password', $admin->password));
    }

    public function test_second_run_without_changes_leaves_every_table_the_same(): void
    {
        $tables = ['users', 'user_roles', 'roles', 'permissions', 'role_permissions', 'categories', 'sub_categories', 'pages', 'seo_settings', 'authors'];
        $snapshot = fn () => collect($tables)->mapWithKeys(fn ($table) => [$table => DB::table($table)->get()->toArray()])->all();

        $before = $snapshot();
        $this->travel(1)->days();
        $this->seed(ProductionSeeder::class);

        $this->assertEquals($before, $snapshot());
    }

    public function test_second_run_keeps_category_page_and_seo_edits(): void
    {
        $edits = ['name' => 'Khel', 'icon' => 'Star', 'meta_title' => 'My title', 'meta_description' => 'My text', 'seo_keywords' => 'mine', 'order_index' => 99, 'is_active' => false];
        Category::where('slug', 'sports')->firstOrFail()->update($edits);
        SubCategory::where('slug', 'madhya-pradesh-bhopal')->firstOrFail()->update(['name' => 'Bhopal City', 'is_active' => false]);
        Page::where('slug', 'about-us')->firstOrFail()->update(['content' => 'My page']);
        SeoSetting::where('page_type', 'homepage')->firstOrFail()->update(['meta_title' => 'My homepage']);

        $this->seed(ProductionSeeder::class);

        $this->assertDatabaseHas('categories', ['slug' => 'sports'] + $edits);
        $this->assertDatabaseHas('sub_categories', ['slug' => 'madhya-pradesh-bhopal', 'name' => 'Bhopal City', 'is_active' => false]);
        $this->assertDatabaseHas('pages', ['slug' => 'about-us', 'content' => 'My page']);
        $this->assertDatabaseHas('seo_settings', ['page_type' => 'homepage', 'meta_title' => 'My homepage']);
        $this->assertSame(13, Category::count());
    }

    public function test_second_run_does_not_duplicate_records_whose_slug_was_changed(): void
    {
        Category::where('slug', 'madhya-pradesh')->firstOrFail()->update(['slug' => 'mp']);
        SubCategory::where('slug', 'madhya-pradesh-indore')->firstOrFail()->update(['slug' => 'indore']);
        Page::where('slug', 'about-us')->firstOrFail()->update(['slug' => 'about']);

        $this->seed(ProductionSeeder::class);

        $this->assertSame(13, Category::count());
        $this->assertSame(15, SubCategory::count());
        $this->assertSame(6, Page::count());
        $this->assertDatabaseHas('categories', ['slug' => 'mp']);
    }

    public function test_second_run_adds_missing_categories_again(): void
    {
        Category::where('slug', 'chhattisgarh')->firstOrFail()->delete();
        SubCategory::where('slug', 'madhya-pradesh-rewa')->firstOrFail()->delete();

        $this->seed(ProductionSeeder::class);

        $category = Category::where('slug', 'chhattisgarh')->firstOrFail();
        $this->assertTrue($category->is_active);
        $this->assertSame(5, $category->subCategories()->count());
        $this->assertDatabaseHas('sub_categories', ['slug' => 'madhya-pradesh-rewa']);
    }

    public function test_second_run_keeps_role_edits(): void
    {
        $editor = Role::where('slug', 'editor')->firstOrFail();
        $editor->update(['name' => 'Desk Editor']);
        $editor->permissions()->detach(Permission::where('slug', 'delete_news')->value('id'));
        $editor->permissions()->attach(Permission::where('slug', 'manage_ads')->value('id'));
        $before = $this->permissionSlugs('editor');

        $this->seed(ProductionSeeder::class);

        $this->assertSame($before, $this->permissionSlugs('editor'));
        $this->assertSame('Desk Editor', $editor->fresh()->name);
    }

    public function test_new_permission_reaches_its_default_roles_without_undoing_staff_changes(): void
    {
        // Same state as a live database seeded before manage_tags was added to the code
        Permission::where('slug', 'manage_tags')->firstOrFail()->delete();
        Role::where('slug', 'editor')->firstOrFail()->permissions()
            ->detach(Permission::where('slug', 'delete_news')->value('id'));

        $this->seed(ProductionSeeder::class);

        $this->assertContains('manage_tags', $this->permissionSlugs('super_admin'));
        $this->assertContains('manage_tags', $this->permissionSlugs('editor'));
        $this->assertNotContains('delete_news', $this->permissionSlugs('editor'));
        $this->assertNotContains('manage_tags', $this->permissionSlugs('reporter'));
    }

    public function test_second_run_does_not_add_another_admin_or_reset_the_password(): void
    {
        $admin = User::where('email', 'owner@example.test')->firstOrFail();
        $admin->update(['email' => 'new-address@example.test', 'password' => 'changed-in-panel']);
        config(['portal.admin.email' => 'owner@example.test', 'portal.admin.password' => null]);

        $this->seed(ProductionSeeder::class);

        $this->assertSame(1, User::count());
        $this->assertTrue(Hash::check('changed-in-panel', $admin->fresh()->password));
    }

    public function test_missing_admin_login_stops_with_a_clear_message(): void
    {
        User::query()->delete();
        config(['portal.admin.password' => null]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_EMAIL and ADMIN_PASSWORD');
        $this->seed(ProductionSeeder::class);
    }

    public function test_super_admin_can_create_a_user_with_a_role_in_the_admin_panel(): void
    {
        $data = [
            'name' => 'New Reporter',
            'email' => 'reporter@example.test',
            'password' => 'a-long-password',
            'role_id' => Role::where('slug', 'reporter')->value('id'),
            'is_active' => '1',
        ];
        $admin = User::where('email', 'owner@example.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->post('/admin/users', $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/users');

        $reporter = User::where('email', 'reporter@example.test')->firstOrFail();
        $this->assertTrue($reporter->hasRole('reporter'));
        $this->actingAs($reporter)->get('/admin/users')->assertForbidden();
    }
}
