<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SitemapRobotsController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

    Route::get('/clear-cache', function () {
        Artisan::call('optimize:clear');
        return 'Cache cleared';
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/','index')->name('index');
        Route::get('/service-details/{id}','serviceDetail')->name('service.detail');
        Route::get('/blog/detail/{id}','blogDetail')->name('blog.detail');
        Route::post('/enquriy/store','enquiryStore')->name('enquiry.store');
    });

    // Admin routes
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.index');

    // Pages    
    Route::prefix('pages')->name('pages.')->controller(LandingPageController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/datatable', 'datatable')->name('datatable');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::delete('/delete-all','deleteAll')->name('deleteAll');
        Route::post('/bulk-upload', 'bulkUpload')->name('bulk.upload');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
    });
    
    // Settings
    Route::prefix('settings')->name('setting.')->controller(SettingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/profile', 'updateProfile')->name('profile.update');
        Route::post('/common', 'updateCommon')->name('settings.update');
    });

    // Sitemap & Robots routes under settings prefix
    Route::prefix('sitemap')->name('sitemap.')->controller(SitemapRobotsController::class)->group(function () {
        Route::get('/sitemap-robots', 'index')->name('sitemap-robots.index');     
        Route::post('/robots-upload',  'upload')->name('robots.upload'); 
        Route::get('/sitemap-download', 'downloadSitemap')->name('sitemap.download');
        Route::get('/robots-download', 'downloadRobots')->name('robots.download');
    });

    // Enquiry
    Route::prefix('enquiry')->name('enquiry.')->controller(EnquiryController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('data.store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/enquiry-delete/{id}', 'destroy')->name('destory');
    });

    // Service
    Route::prefix('service')->name('service.')->controller(ServiceController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/service-delete/{id}', 'destroy')->name('destory');
    });

    // Blogs
    Route::prefix('blog')->name('blog.')->controller(BlogController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destory');
    });

    // Review
    Route::prefix('review')->name('review.')->controller(ReviewController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destory');
    });

    // Plan
    Route::prefix('plan')->name('plan.')->controller(PlanController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destory');
    });

    // Faqs
    Route::prefix('faq')->name('faq.')->controller(FaqController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::get('/edit', 'edit')->name('edit');
        Route::put('/update', 'update')->name('update');
        Route::post('/delete/{id}', 'destroy')->name('destory');
    });

    // Notification
    Route::prefix('notification')->name('notification.')->controller(NotificationController::class)->group(function () {
        Route::get('/list', 'index')->name('index');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });
});

//Landing Page
Route::get('/{slug}', [HomeController::class, 'landing'])->where('slug', '^(?!admin).*');
