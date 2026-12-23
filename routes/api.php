<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\EnsureSuperAdmin;

/*
|--------------------------------------------------------------------------
| API Routes - V1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    // Auth Routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/social-login', [AuthController::class, 'mockSocialLogin']);

    // Public Frontend Routes
    Route::get('/homepage', [PublicController::class, 'getHomepage']);
    Route::get('/news/detail/{slug}', [PublicController::class, 'getNewsDetail']);
    Route::get('/category/{slug}', [PublicController::class, 'getCategoryNews']);
    Route::get('/videos', [PublicController::class, 'getVideoNews']);
    Route::get('/search', [PublicController::class, 'search']);
    Route::post('/news/{id}/comments', [PublicController::class, 'postComment']);
    
    Route::get('/ads', [PublicController::class, 'getAds']);
    Route::get('/menus', [PublicController::class, 'getMenus']);
    Route::get('/pages/{slug}', [PublicController::class, 'getPage']);
    Route::get('/languages', [PublicController::class, 'getLanguages']);
    
    // Live feeds & interactive actions
    Route::post('/news/{id}/share', [PublicController::class, 'shareNews']);
    Route::get('/breaking-news', [PublicController::class, 'getBreakingNews']);
    Route::get('/fact-checks', [PublicController::class, 'getFactChecks']);
    Route::get('/elections', [PublicController::class, 'getElections']);
    Route::get('/sports', [PublicController::class, 'getSports']);

    // Sitemap & robots.txt (served via API prefix for SPA ease)
    Route::get('/sitemap.xml', [PublicController::class, 'getSitemap']);
    Route::get('/robots.txt', [PublicController::class, 'getRobotsTxt']);

    // Categories List for Frontend Layout
    Route::get('/categories', [AdminController::class, 'indexCategories']);
    Route::get('/tags', [AdminController::class, 'indexTags']);
    Route::get('/authors', [AdminController::class, 'indexAuthors']);
    Route::get('/authors/{id}', [PublicController::class, 'getAuthorProfile']);
    Route::get('/reporters', [AdminController::class, 'indexReporters']);

    // Authenticated & Role-Secured Routes
    Route::middleware('auth:sanctum')->group(function () {
        
        // Member Profile & 2FA
        Route::get('/auth/profile', [AuthController::class, 'profile']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/2fa/enable', [AuthController::class, 'enable2FA']);
        Route::post('/auth/2fa/confirm', [AuthController::class, 'confirm2FA']);
        Route::post('/auth/2fa/disable', [AuthController::class, 'disable2FA']);

        // Admin CMS Routes. The admin panel does not use these, so they are for Super Admins only.
        Route::prefix('admin')->middleware(EnsureSuperAdmin::class)->group(function () {
            
            // Dashboard Stats
            Route::get('/dashboard', [AdminController::class, 'getDashboardStats']);

            // News Management
            Route::get('/news', [AdminController::class, 'indexNews']);
            Route::post('/news', [AdminController::class, 'storeNews']);
            Route::put('/news/{id}', [AdminController::class, 'updateNews']);
            Route::delete('/news/{id}', [AdminController::class, 'destroyNews']);

            // Categories Management
            Route::post('/categories', [AdminController::class, 'storeCategory']);
            Route::put('/categories/{id}', [AdminController::class, 'updateCategory']);
            Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory']);

            // Subcategories Management
            Route::post('/subcategories', [AdminController::class, 'storeSubCategory']);
            Route::put('/subcategories/{id}', [AdminController::class, 'updateSubCategory']);
            Route::delete('/subcategories/{id}', [AdminController::class, 'destroySubCategory']);

            // Tags Management
            Route::post('/tags', [AdminController::class, 'storeTag']);
            Route::put('/tags/{id}', [AdminController::class, 'updateTag']);
            Route::delete('/tags/{id}', [AdminController::class, 'destroyTag']);

            // Cricket Matches Management
            Route::get('/cricket-matches', [AdminController::class, 'indexCricketMatches']);
            Route::post('/cricket-matches', [AdminController::class, 'storeCricketMatch']);
            Route::put('/cricket-matches/{id}', [AdminController::class, 'updateCricketMatch']);
            Route::delete('/cricket-matches/{id}', [AdminController::class, 'destroyCricketMatch']);

            // Election Standings Management
            Route::get('/election-results', [AdminController::class, 'indexElectionResults']);
            Route::post('/election-results', [AdminController::class, 'storeElectionResult']);
            Route::put('/election-results/{id}', [AdminController::class, 'updateElectionResult']);
            Route::delete('/election-results/{id}', [AdminController::class, 'destroyElectionResult']);

            // Authors Management
            Route::post('/authors', [AdminController::class, 'storeAuthor']);
            Route::put('/authors/{id}', [AdminController::class, 'updateAuthor']);
            Route::delete('/authors/{id}', [AdminController::class, 'destroyAuthor']);

            // Reporters Management
            Route::post('/reporters', [AdminController::class, 'storeReporter']);
            Route::put('/reporters/{id}', [AdminController::class, 'updateReporter']);
            Route::delete('/reporters/{id}', [AdminController::class, 'destroyReporter']);

            // User Management
            Route::get('/users', [AdminController::class, 'indexUsers']);
            Route::post('/users', [AdminController::class, 'storeUser']);
            Route::put('/users/{id}', [AdminController::class, 'updateUser']);
            Route::delete('/users/{id}', [AdminController::class, 'destroyUser']);
            Route::patch('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus']);

            // SEO Settings
            Route::get('/seo', [AdminController::class, 'indexSeoSettings']);
            Route::post('/seo', [AdminController::class, 'storeSeoSetting']);
            Route::put('/seo/{id}', [AdminController::class, 'updateSeoSetting']);

            // Video News Management
            Route::get('/video-news', [AdminController::class, 'indexVideoNews']);
            Route::post('/video-news', [AdminController::class, 'storeVideoNews']);
            Route::put('/video-news/{id}', [AdminController::class, 'updateVideoNews']);
            Route::delete('/video-news/{id}', [AdminController::class, 'destroyVideoNews']);

            // Roles & Permissions Matrix
            Route::get('/roles-permissions', [AdminController::class, 'getRolePermissionMatrix']);
            Route::put('/roles-permissions', [AdminController::class, 'updateRolePermissionMatrix']);

            // Media Library Management
            Route::get('/media', [AdminController::class, 'getMedia']);
            Route::post('/media/upload', [AdminController::class, 'uploadMedia']);
            Route::delete('/media/{id}', [AdminController::class, 'deleteMedia']);

            // Comments Moderation
            Route::get('/comments', [AdminController::class, 'getComments']);
            Route::patch('/comments/{id}/status', [AdminController::class, 'updateCommentStatus']);

            // Advertisements
            Route::get('/ads', [AdminController::class, 'indexAds']);
            Route::post('/ads', [AdminController::class, 'storeAd']);
            Route::put('/ads/{id}', [AdminController::class, 'updateAd']);
            Route::delete('/ads/{id}', [AdminController::class, 'destroyAd']);

            // Menu Builder
            Route::post('/menus', [AdminController::class, 'storeMenu']);

            // Custom Page Builder
            Route::get('/pages', [AdminController::class, 'indexPages']);
            Route::post('/pages', [AdminController::class, 'storePage']);
            Route::put('/pages/{id}', [AdminController::class, 'updatePage']);
            Route::delete('/pages/{id}', [AdminController::class, 'destroyPage']);
        });
    });
});
