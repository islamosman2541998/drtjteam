<?php

use App\Http\Controllers\Front\ArchiveController;
use App\Http\Controllers\Front\ContentController;
use App\Http\Controllers\Front\FormController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\LegacyController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Front\SeoController;
use App\Support\Redirector;
use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';

// Search engine files
Route::get('robots.txt', [SeoController::class, 'robots']);
Route::get('sitemap.xml', [SeoController::class, 'index']);
Route::get('sitemap-{type}.xml', [SeoController::class, 'sitemap'])->where('type', '[a-z]+');
Route::get('feed', [SeoController::class, 'feed']);
Route::get('site.webmanifest', [SeoController::class, 'manifest']);

// Old WordPress addresses (images, AIOSEO sitemaps, feeds) → their new place, 301.
Route::get('wp-content/uploads/{path}', [LegacyController::class, 'upload'])->where('path', '.+');
Route::get('{type}-sitemap.xml', [LegacyController::class, 'sitemap'])->where('type', '[a-z]+');
Route::get('comments/feed', [LegacyController::class, 'feed']);
Route::get('sitemap.rss', [LegacyController::class, 'feed']);
Route::get('{path}/feed', [LegacyController::class, 'feed'])->where('path', '.+');

$front = function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('search', [SearchController::class, 'index'])->name('search');
    Route::post('booking', [FormController::class, 'booking'])->middleware('throttle:booking')->name('booking');
    Route::post('comments/{post}', [FormController::class, 'comment'])->middleware('throttle:comments')->name('comments');
    Route::get('category/{path}', [ArchiveController::class, 'category'])->where('path', '.+')->name('category');
    Route::get('author/{username}/{pager?}', [ArchiveController::class, 'author'])->where('pager', 'page/\d+')->name('author');
    Route::get('{year}/{path}', [ArchiveController::class, 'date'])->where(['year' => '\d{4}', 'path' => '\d{2}(/\d{2})?(/page/\d+)?'])->name('date');
    Route::get('{slug}', [ContentController::class, 'show'])->where('slug', '[^/]+')->name('content');
};

Route::prefix('en')->name('en.')->middleware(['locale:en', 'page.cache'])->group($front);
Route::name('ar.')->middleware(['locale:ar', 'page.cache'])->group($front);

Route::fallback(fn () => Redirector::handle() ?? abort(404));
