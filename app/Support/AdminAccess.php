<?php

namespace App\Support;

use App\Models\News;
use App\Models\User;

/**
 * Which admin pages a staff member can open. Used by the admin menu and to choose the page shown after login.
 * The permissions must match the checks in AdminPortalController.
 */
class AdminAccess
{
    /** Menu order: path => [label, permission]. A null permission means super admin only. */
    private const PAGES = [
        'dashboard' => ['Dashboard', 'view_analytics'],
        'news' => ['News', 'create_news'],
        'categories' => ['Categories', 'manage_categories'],
        'subcategories' => ['Subcategories', 'manage_categories'],
        'authors' => ['Authors', 'manage_users'],
        'reporters' => ['Reporters', 'manage_users'],
        'tags' => ['Tags', 'manage_tags'],
        'cricket' => ['Cricket', 'publish_news'],
        'elections' => ['Elections', 'publish_news'],
        'videos' => ['Videos', 'create_news'],
        'users' => ['Users', 'manage_users'],
        'seo' => ['SEO', 'manage_seo'],
        'media' => ['Media', 'manage_users'],
        'permissions' => ['Permissions', null],
        'menus' => ['Menus', 'manage_categories'],
        'social-links' => ['Social Links', 'manage_categories'],
        'ads' => ['Ads', 'manage_ads'],
        'pages' => ['Pages', 'manage_seo'],
        'comments' => ['Comments', 'view_analytics'],
    ];

    public static function canOpen(User $user, string $page): bool
    {
        if (!isset(self::PAGES[$page])) {
            return false;
        }
        $permission = self::PAGES[$page][1];

        return $user->hasRole('super_admin') || ($permission !== null && $user->hasPermission($permission));
    }

    /** Edit News: see and edit news from everyone. Without it, staff see only what they created. */
    public static function seesAllNews(User $user): bool
    {
        return $user->hasRole('super_admin') || $user->hasPermission('edit_news');
    }

    public static function canPublishNews(User $user): bool
    {
        return $user->hasRole('super_admin') || $user->hasPermission('publish_news');
    }

    public static function canDeleteNews(User $user): bool
    {
        return $user->hasRole('super_admin') || $user->hasPermission('delete_news');
    }

    /** Once an article is published, scheduled or archived, only staff who can publish may change it. */
    public static function canChangeNews(User $user, News $news): bool
    {
        return self::canPublishNews($user) || in_array($news->status, ['draft', 'pending_review'], true);
    }

    /** Pages for the admin menu: path => label. */
    public static function menu(User $user): array
    {
        $pages = array_filter(self::PAGES, fn (string $page) => self::canOpen($user, $page), ARRAY_FILTER_USE_KEY);

        return array_map(fn (array $page) => $page[0], $pages);
    }

    /** Address of the first page this person can open, or null if there is none. */
    public static function firstUrl(User $user): ?string
    {
        $page = array_key_first(self::menu($user));

        return $page === null ? null : self::url($page);
    }

    public static function url(string $page): string
    {
        return match ($page) {
            'dashboard' => route('admin.home'),
            'media' => route('admin.media'),
            'permissions' => route('admin.permissions'),
            default => route('admin.resources.index', $page),
        };
    }
}
