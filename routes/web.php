<?php

use Illuminate\Support\Facades\Route;
use League\CommonMark\Environment\Environment;
use App\Http\Controllers\Admin\AuthController;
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
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\SitemapRobotsController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('frontend.index');
})->name('home');

Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

Route::get('/contact', function () {
    return view('frontend.contact');
})->name('contact');

Route::get('/etp', function () {
    return view('frontend.etp');
})->name('etp');

Route::get('/stp', function () {
    return view('frontend.stp');
})->name('stp');

Route::get('/mbr', function () {
    return view('frontend.mbr');
})->name('mbr');

Route::get('/sbr', function () {
    return view('frontend.sbr');
})->name('sbr');

Route::get('/mbbr', function () {
    return view('frontend.mbbr');
})->name('mbbr');

Route::get('/ecosbr', function () {
    return view('frontend.ecosbr');
})->name('ecosbr');

Route::get('/zlr', function () {
    return view('frontend.zlr');
})->name('zlr');

Route::get('/bio-digester', function () {
    return view('frontend.bio-disaster');
})->name('bio-digester');

Route::get('/grease-trap-chamber', function () {
    return view('frontend.grease');
})->name('grease');

Route::get('/reverse-osmosis', function () {
    return view('frontend.reverse-osmosis');
})->name('reverse-osmosis');

Route::get('/water-softener', function () {
    return view('frontend.water-softener');
})->name('water-softener');

Route::get('/ultra-filter', function () {
    return view('frontend.ultra-filter');
})->name('ultra-filter');

Route::get('/deminerlization', function () {
    return view('frontend.deminerlization');
})->name('demineralization');

Route::get('/solar-power-plant', function () {
    return view('frontend.solar-power-plant');
})->name('solar-power-plant');

Route::get('/bio-gas', function () {
    return view('frontend.bio-gas');
})->name('bio-gas');

Route::get('/organic-waste-converter', function () {
    return view('frontend.organic-waste');
})->name('organic-waste-converter');

Route::get('/storage-tank', function () {
    return view('frontend.storage');
})->name('storage-tank');

Route::get('/founder-president', function () {
    return view('frontend.founder_president');
})->name('founder-president');

Route::get('/operation-maintainence', function () {
    return view('frontend.operation-maintainence');
})->name('operation-maintainence');

Route::get('/chemical-spares', function () {
    return view('frontend.chemical-spares');
})->name('chemical-spares');

Route::get('/annual-maintainance', function () {
    return view('frontend.annual-maintainance');
})->name('annual-maintainance');

Route::get('/agriculture', function () {
    return view('frontend.agriculture');
})->name('agriculture');

Route::get('/boiler-feed-water', function () {
    return view('frontend.boiler-feed-water');
})->name('boiler-feed-water');

Route::get('/coir-industry', function () {
    return view('frontend.coir-industry');
})->name('coir-industry');

Route::get('/environmental', function () {
    return view('frontend.environmental');
})->name('environmental');

Route::get('/food-beverage', function () {
    return view('frontend.food-beverage');
})->name('food-beverage');

Route::get('/hospital', function () {
    return view('frontend.hospital');
})->name('hospital');

Route::get('/hotel-restaurent', function () {
    return view('frontend.hotel-restaurent');
})->name('hotel-restaurent');

Route::get('/municipality', function () {
    return view('frontend.municipality');
})->name('municipality');

Route::get('/power-energy', function () {
    return view('frontend.power-energy');
})->name('power-energy');

Route::get('/spot-free', function () {
    return view('frontend.spot-free');
})->name('spot-free');

Route::get('/refinery', function () {
    return view('frontend.refinery');
})->name('refinery');

Route::get('/automobile', function () {
    return view('frontend.automobile');
})->name('automobile');

Route::get('/pharma-food', function () {
    return view('frontend.pharma-food');
})->name('pharma-food');

Route::get('/heavy-engineering', function () {
    return view('frontend.heavy-engineering');
})->name('heavy-engineering');

Route::get('/paper', function () {
    return view('frontend.paper');
})->name('paper');

Route::get('/leather', function () {
    return view('frontend.leather');
})->name('leather');

Route::get('/institution', function () {
    return view('frontend.institution');
})->name('institution');

Route::get('/rice-mill', function () {
    return view('frontend.rice-mill');
})->name('rice-mill');

Route::get('/turnkey', function () {
    return view('frontend.turnkey');
})->name('turnkey');

Route::get('/distillery-waste', function () {
    return view('frontend.distillery-waste');
})->name('distillery-waste');

Route::get('/gold-factories', function () {
    return view('frontend.gold-factories');
})->name('gold-factories');

Route::get('/dairy', function () {
    return view('frontend.dairy');
})->name('dairy');

Route::get('/construction-building', function () {
    return view('frontend.construction-building');
})->name('construction-building');

Route::get('/textile', function () {
    return view('frontend.textile-industry');
})->name('textile-industry');

Route::get('/careers', function () {
    return view('frontend.careers');
})->name('careers');



Route::get('/iron', function () {
    return view('frontend.iron');
})->name('iron');

Route::get('/hydro', function () {
    return view('frontend.hydro');
})->name('hydro');

Route::get('gallery', function () {
    return view('frontend.gallery');
})->name('gallery');

Route::get('vlog', function () {
    return view('frontend.vlog');
})->name('vlog');

Route::get('blog-detail', function () {
    return view('frontend.blog-detail');
})->name('blog-detail');

//landing//

Route::get('/landing', function () {
    return view('frontend.landing-pages.index');
})->name('landing');

// Route::get('/landing', function () {
//     return view('frontend.landing-pages.final-landingpage');
// })->name('finallanding');

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return 'Cache cleared';
});
Route::get('/math-captcha', function () {
    $num1 = rand(1, 20);
    $num2 = rand(1, 20);

    session(['math_captcha' => $num1 + $num2]);

    return response()->json([
        'question' => "$num1 + $num2 = ?"
    ]);
});
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/blog', 'blog')->name('blog');
    Route::post('/job-apply', 'jobApply')->name('job.apply');
    Route::get('/service-details/{slug}', 'serviceDetail')->name('service.detail');
    Route::get('/blog/detail/{slug}', 'blogDetail')->name('blog.detail');
    Route::post('/enquriy/store', 'enquiryStore')->name('enquiry.store');
    Route::get('/careers', 'careersPage')->name('careers');
    Route::get('/testimonial', 'testimonialPage')->name('testimonial');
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
        Route::delete('/delete-all', 'deleteAll')->name('deleteAll');
        Route::post('/bulk-upload', 'bulkUpload')->name('bulk.upload');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
    });
    Route::get('careers', [CareerController::class, 'index'])->name('careers.index');
    Route::get('careers/create', [CareerController::class, 'create'])->name('careers.create');
    Route::post('careers/store', [CareerController::class, 'store'])->name('careers.store');
    Route::get('careers/edit/{id}', [CareerController::class, 'edit'])->name('careers.edit');
    Route::put('careers/update/{id}', [CareerController::class, 'update'])->name('careers.update');
    Route::delete('careers/delete/{id}', [CareerController::class, 'destroy'])->name('careers.destroy');

    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::post('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');

    Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial.index');
    Route::get('/testimonial/create', [TestimonialController::class, 'create'])->name('testimonial.create');
    Route::post('/testimonial/store', [TestimonialController::class, 'store'])->name('testimonial.store');
    Route::get('/testimonial/edit/{id}', [TestimonialController::class, 'edit'])->name('testimonial.edit');
    Route::post('/testimonial/update/{id}', [TestimonialController::class, 'update'])->name('testimonial.update');
    Route::delete('/testimonial/delete/{id}', [TestimonialController::class, 'delete'])->name('testimonial.delete');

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
// Route::get('/finallanding', [HomeController::class, 'landing'])->name('landing');
Route::get('/{slug}', [HomeController::class, 'landing'])->where('slug', '^(?!admin).*');
