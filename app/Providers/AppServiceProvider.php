<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;

use App\Models\News;
use App\Models\SocialLink;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.portal', 'portal.*'], function ($view) {
            if (!isset($view->getData()['categories'])) {
                try {
                    if (Schema::hasTable('categories')) {
                        $view->with('categories', Category::where('is_active', true)->orderBy('order_index')->get());
                    }
                } catch (\Throwable $e) {
                    $view->with('categories', collect());
                }
            }

            if (!isset($view->getData()['breakingNews'])) {
                try {
                    if (Schema::hasTable('news')) {
                        $breaking = News::published()
                            ->where('is_breaking', true)
                            ->latest('publish_date')
                            ->take(6)
                            ->get();

                        if ($breaking->isEmpty()) {
                            $breaking = News::where('is_breaking', true)->latest('publish_date')->take(6)->get();
                        }
                        if ($breaking->isEmpty()) {
                            $breaking = News::latest('publish_date')->take(6)->get();
                        }
                        $view->with('breakingNews', $breaking);
                    }
                } catch (\Throwable $e) {
                    $view->with('breakingNews', collect());
                }
            }

            if (!isset($view->getData()['socialLinks'])) {
                try {
                    if (Schema::hasTable('social_links')) {
                        $socialLinks = Cache::remember('portal_social_links', 600, function () {
                            return SocialLink::where('is_active', true)
                                ->orderBy('order_index')
                                ->orderBy('id')
                                ->get();
                        });
                        $socialLinks = [];
                        $view->with('socialLinks', $socialLinks);
                    } else {
                        $view->with('socialLinks', collect());
                    }
                } catch (\Throwable $e) {
                    $view->with('socialLinks', collect());
                }
            }
        });
    }
}
