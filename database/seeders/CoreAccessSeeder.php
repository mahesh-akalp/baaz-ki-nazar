<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Adds missing permissions and roles only. Existing roles keep the permissions staff gave them;
 * they only receive permissions that are new to this database.
 */
class CoreAccessSeeder extends Seeder
{
    public function run(): void
    {
        // All or nothing: a half-finished run would leave new permissions without their roles
        DB::transaction(fn () => $this->seedAccess());
    }

    private function seedAccess(): void
    {
        $permissions = [
            ['name' => 'Create News', 'slug' => 'create_news', 'description' => 'Create new news articles'],
            ['name' => 'Edit News', 'slug' => 'edit_news', 'description' => 'See and edit news from everyone. Without it, staff see only their own'],
            ['name' => 'Delete News', 'slug' => 'delete_news', 'description' => 'Delete news articles'],
            ['name' => 'Publish News', 'slug' => 'publish_news', 'description' => 'Approve and publish news articles'],
            ['name' => 'Manage Categories', 'slug' => 'manage_categories', 'description' => 'Manage categories and sub-categories'],
            ['name' => 'Manage Tags', 'slug' => 'manage_tags', 'description' => 'Manage news tags'],
            ['name' => 'Manage Users', 'slug' => 'manage_users', 'description' => 'Add, edit, delete users and authors'],
            ['name' => 'Manage Ads', 'slug' => 'manage_ads', 'description' => 'Configure and schedule ads'],
            ['name' => 'Manage SEO', 'slug' => 'manage_seo', 'description' => 'Configure global and page SEO settings'],
            ['name' => 'View Analytics', 'slug' => 'view_analytics', 'description' => 'Access system traffic and report dashboard'],
        ];

        $permissionIds = [];
        $newPermissions = [];
        foreach ($permissions as $permission) {
            $record = Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
            $permissionIds[$permission['slug']] = $record->id;
            if ($record->wasRecentlyCreated) {
                $newPermissions[] = $permission['slug'];
            }
        }

        $roles = [
            'super_admin' => ['name' => 'Super Admin', 'description' => 'Full administrative access', 'permissions' => array_keys($permissionIds)],
            'admin' => ['name' => 'Admin', 'description' => 'General administrative access', 'permissions' => ['create_news', 'edit_news', 'delete_news', 'publish_news', 'manage_categories', 'manage_tags', 'manage_ads', 'manage_seo', 'view_analytics']],
            'editor' => ['name' => 'Editor', 'description' => 'Review and publish content', 'permissions' => ['create_news', 'edit_news', 'delete_news', 'publish_news', 'manage_categories', 'manage_tags', 'view_analytics']],
            'sub_editor' => ['name' => 'Sub Editor', 'description' => 'Draft and edit content', 'permissions' => ['create_news', 'edit_news', 'manage_tags']],
            'reporter' => ['name' => 'Reporter', 'description' => 'Submit field reports', 'permissions' => ['create_news']],
            'content_writer' => ['name' => 'Content Writer', 'description' => 'Write news articles', 'permissions' => ['create_news']],
            'seo_manager' => ['name' => 'SEO Manager', 'description' => 'Manage SEO metadata and keywords', 'permissions' => ['manage_seo', 'view_analytics']],
            'advertisement_manager' => ['name' => 'Advertisement Manager', 'description' => 'Manage banner and script ads', 'permissions' => ['manage_ads', 'view_analytics']],
            'moderator' => ['name' => 'Moderator', 'description' => 'Approve comments', 'permissions' => ['view_analytics']],
            'guest_author' => ['name' => 'Guest Author', 'description' => 'External contributor', 'permissions' => ['create_news']],
        ];

        foreach ($roles as $slug => $role) {
            $record = Role::firstOrCreate(
                ['slug' => $slug],
                ['name' => $role['name'], 'description' => $role['description']]
            );

            // A new role gets its full default set, an existing role only the new permissions
            $toAdd = $record->wasRecentlyCreated
                ? $role['permissions']
                : array_intersect($role['permissions'], $newPermissions);

            $record->permissions()->syncWithoutDetaching(array_map(
                fn (string $permission) => $permissionIds[$permission],
                array_values($toAdd)
            ));
        }
    }
}