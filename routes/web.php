<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\PortalController;

// Public Portal Routes
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/news/{slug}', [PortalController::class, 'news'])->name('news.show');
Route::get('/category/{slug}', [PortalController::class, 'category'])->name('category.show');
Route::get('/search', [PortalController::class, 'search'])->name('search');
Route::get('/author/{id}', [PortalController::class, 'author'])->name('author.show');
Route::get('/page/{slug}', [PortalController::class, 'page'])->name('page.show');
Route::get('/videos', [PortalController::class, 'videos'])->name('videos');
Route::view('/epaper', 'portal.epaper')->name('epaper');

// Specialized Public Sections
// The public /elections and /sports pages are turned off because they show made-up results.
// To turn them back on:
//   1. Replace the made-up numbers in PortalController (elections, sports) and in
//      portal/elections.blade.php and portal/sports.blade.php with real data.
//   2. Uncomment the two routes below.
//   3. Restore the links marked "Election page link" and "Elections and sports links"
//      in layouts/portal.blade.php.
// Route::get('/elections', [PortalController::class, 'elections'])->name('elections');
// Route::get('/sports', [PortalController::class, 'sports'])->name('sports');
Route::get('/fact-check', [PortalController::class, 'factChecks'])->name('fact-check');

// Interactive Public Actions (Share, Comment, Breaking News, TTS Audio, Live Stats)
Route::post('/news/{newsId}/share', [PortalController::class, 'share'])->name('news.share');
Route::get('/api/news/{newsId}/stats', [PortalController::class, 'newsStats'])->name('api.news-stats');
Route::post('/news/{newsId}/comments', [PortalController::class, 'comment'])->name('comments.store');
Route::get('/api/live-breaking', [PortalController::class, 'liveBreaking'])->name('api.live-breaking');
Route::get('/api/tts/stream', [PortalController::class, 'ttsStream'])->name('api.tts-stream');

// Staff & Editorial Authentication
Route::get('/login', [PortalController::class, 'showLogin'])->name('login');
Route::post('/login', [PortalController::class, 'login'])->name('login.submit');
Route::post('/logout', [PortalController::class, 'logout'])->middleware('auth')->name('logout');

// Direct Image Streaming Route (Fallback for Shared Hosting/XAMPP)
Route::get('/storage/uploads/{file}', function ($file) {
    $path = public_path('storage/uploads/' . $file);
    if (!file_exists($path)) {
        $path = storage_path('app/public/uploads/' . $file);
    }
    abort_unless(file_exists($path), 404);
    return response()->file($path);
})->where('file', '[A-Za-z0-9_\-\.]+')->name('storage.uploads');

// Admin CMS Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminPortalController::class, 'dashboard'])->name('home');
    Route::get('/permissions', [AdminPortalController::class, 'permissions'])->name('permissions');
    Route::put('/permissions', [AdminPortalController::class, 'updatePermissions'])->name('permissions.update');
    Route::get('/media', [AdminPortalController::class, 'media'])->name('media');
    Route::post('/media', [AdminPortalController::class, 'uploadMedia'])->name('media.upload');
    Route::delete('/media/{id}', [AdminPortalController::class, 'deleteMedia'])->whereNumber('id')->name('media.delete');
    Route::post('/editor-image', [AdminPortalController::class, 'uploadEditorImage'])->name('admin.editor-image');

    Route::get('/{resource}', [AdminPortalController::class, 'index'])
        ->where('resource', 'news|categories|subcategories|tags|authors|reporters|cricket|elections|videos|users|ads|seo|menus|pages|comments|social-links')
        ->name('resources.index');
    Route::post('/{resource}', [AdminPortalController::class, 'store'])
        ->where('resource', 'news|categories|subcategories|tags|authors|reporters|cricket|elections|videos|users|ads|seo|menus|pages|comments|social-links')
        ->name('resources.store');
    Route::put('/{resource}/{id}', [AdminPortalController::class, 'update'])
        ->where('resource', 'news|categories|subcategories|tags|authors|reporters|cricket|elections|videos|users|ads|seo|menus|pages|comments|social-links')
        ->whereNumber('id')->name('resources.update');
    Route::delete('/{resource}/{id}', [AdminPortalController::class, 'destroy'])
        ->where('resource', 'news|categories|subcategories|tags|authors|reporters|cricket|elections|videos|users|ads|seo|menus|pages|comments|social-links')
        ->whereNumber('id')->name('resources.destroy');
});

Route::fallback(fn () => response()->view('errors.404', [], 404));
