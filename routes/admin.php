<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

/*
| Dashboard routes. The prefix comes from ADMIN_PATH in .env (default "admin").
*/

$crud = function (string $name, string $controller, array $extra = []) {
    Route::get("$name/export", [$controller, 'export'])->name("$name.export");
    Route::post("$name/bulk", [$controller, 'bulk'])->name("$name.bulk");
    Route::post("$name/{id}/toggle/{field}", [$controller, 'toggle'])->name("$name.toggle")->whereNumber('id');
    Route::post("$name/sort", [$controller, 'sort'])->name("$name.sort");
    foreach ($extra as $method => $definition) {
        [$verb, $uri] = $definition;
        Route::$verb("$name/$uri", [$controller, $method])->name("$name.$method");
    }
    Route::resource($name, $controller)->except('show')->parameters([$name => 'id'])->whereNumber('id');
};

Route::prefix(config('admin.path', 'admin'))->name('admin.')->middleware('admin.locale')->group(function () use ($crud) {
    Route::get('lang/{locale}', [Admin\LocaleController::class, 'switch'])->name('locale')->whereIn('locale', ['ar', 'en']);

    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('admin')->group(function () use ($crud) {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile');
        Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::post('upload', [Admin\MediaController::class, 'upload'])->name('upload');
        Route::get('slug', [Admin\MediaController::class, 'slug'])->name('slug');

        // Content: admins and editors
        $crud('posts', Admin\PostController::class);
        $crud('categories', Admin\CategoryController::class);
        $crud('pages', Admin\PageController::class);
        $crud('news', Admin\NewsController::class);
        $crud('treatments', Admin\TreatmentController::class);
        $crud('clinics', Admin\ClinicController::class);
        $crud('services', Admin\ServiceController::class);
        $crud('appointments', Admin\AppointmentController::class, ['status' => ['post', '{id}/status']]);
        $crud('comments', Admin\CommentController::class);
        $crud('menu-items', Admin\MenuItemController::class);
        $crud('social-links', Admin\SocialLinkController::class);

        // Site configuration: admins only
        Route::middleware('admin:admin')->group(function () use ($crud) {
            $crud('users', Admin\UserController::class);
            $crud('redirects', Admin\RedirectController::class);
            Route::get('settings/{tab?}', [Admin\SettingsController::class, 'edit'])->name('settings');
            Route::put('settings/{tab}', [Admin\SettingsController::class, 'update'])->name('settings.update');
            Route::post('cache/clear', [Admin\CacheController::class, 'clear'])->name('cache.clear');
            Route::post('cache/optimize', [Admin\CacheController::class, 'optimize'])->name('cache.optimize');
            Route::post('cache/warm', [Admin\CacheController::class, 'warm'])->name('cache.warm');
        });
    });
});
