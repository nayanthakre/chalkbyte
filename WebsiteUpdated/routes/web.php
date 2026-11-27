<?php

use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\HeroBannerController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\DashboardController as LegacyDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlotController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Multi-Page Routes & Interactive Application
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('gaze.index');
Route::get('/public', [HomeController::class, 'index']);

Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/about-us', [HomeController::class, 'about']);

Route::get('/why-choose-us', [HomeController::class, 'whyChooseUs'])->name('why-choose-us');
Route::get('/why-choose', [HomeController::class, 'whyChooseUs']);

Route::get('/vision-mission', [HomeController::class, 'visionMission'])->name('vision-mission');
Route::get('/vision-and-mission', [HomeController::class, 'visionMission']);

Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/faqs', [HomeController::class, 'faq']);

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/contact-us', [HomeController::class, 'contact']);
Route::post('/contact', [HomeController::class, 'contactSubmit']);
Route::post('/contact-us', [HomeController::class, 'contactSubmit']);

Route::post('/contact-submit', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/newsletter-subscribe', [HomeController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Fallback route for media uploads (returns 200 OK to prevent 404)
|--------------------------------------------------------------------------
*/
Route::any('/api/upload-media', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'status' => 'success',
        'message' => 'Media received and handled by client Firebase/IndexedDB storage',
    ], 200);
});

Route::match(['GET', 'POST', 'OPTIONS'], '/api/proxy-pdf', function (\Illuminate\Http\Request $request) {
    if ($request->isMethod('OPTIONS')) {
        return response('', 204, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => '*',
        ]);
    }
    $url = $request->input('url') ?: $request->query('url');
    if (!$url || !preg_match('#^https?://#i', $url)) {
        return response('Invalid URL', 400);
    }
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
        $data = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE) ?: 'application/pdf';
        curl_close($ch);

        if ($httpCode >= 400 || !$data) {
            return response('Could not retrieve remote document', $httpCode ?: 502, [
                'Access-Control-Allow-Origin' => '*',
            ]);
        }

        return response($data, 200, [
            'Content-Type' => $contentType,
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => '*',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    } catch (\Throwable $e) {
        return response($e->getMessage(), 500, [
            'Access-Control-Allow-Origin' => '*',
        ]);
    }
});

/*
|--------------------------------------------------------------------------
| Connected React + Supabase Web App (Admin Panel & Student Portal)
|--------------------------------------------------------------------------
*/
$serveWebAppIndex = function () {
    $indexPath = public_path('webapp/index.html');
    abort_unless(file_exists($indexPath), 404, 'Web App build not found. Run npm run build:laravel inside Project.');
    return response(file_get_contents($indexPath), 200, [
        'Content-Type' => 'text/html; charset=UTF-8',
        'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
    ]);
};

Route::get('/app', $serveWebAppIndex)->name('webapp.index');

Route::get('/student', function () {
    return redirect('/app');
})->name('student.portal');

Route::get('/student/login', function () {
    return redirect('/app/login');
})->name('student.login');

Route::get('/app/admin/login', function () {
    return redirect()->route('webapp.admin');
})->name('webapp.admin.login');

Route::get('/app/admin', $serveWebAppIndex)->name('webapp.admin');

Route::get('/app/login', $serveWebAppIndex)->name('webapp.student');

Route::get('/app/{any}', $serveWebAppIndex)
    ->where('any', '.*')
    ->name('webapp.app');

Route::get('/webapp/{any}', function (string $any) {
    $safePath = str_replace(['..', '\\'], ['', '/'], $any);
    $assetPath = public_path('webapp/' . ltrim($safePath, '/'));
    abort_unless($safePath !== '' && is_file($assetPath), 404);
    $ext = strtolower(pathinfo($assetPath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'js' => 'application/javascript; charset=UTF-8',
        'mjs' => 'application/javascript; charset=UTF-8',
        'css' => 'text/css; charset=UTF-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'json' => 'application/json',
        'woff2' => 'font/woff2',
    ];
    return response(file_get_contents($assetPath), 200, [
        'Content-Type' => $mimeTypes[$ext] ?? 'application/octet-stream',
    ]);
})->where('any', '.*')->name('webapp.assets');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AdminAuthController::class, 'logout']);

// Convenience redirect for standard login
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Admin Profile & Security
    Route::get('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Admin\AdminProfileController::class, 'updatePassword'])->name('profile.password');

    // Website Settings
    Route::get('/settings', [WebsiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [WebsiteSettingController::class, 'update'])->name('settings.update');

    // Hero Banner
    Route::get('/hero', [HeroBannerController::class, 'edit'])->name('hero.edit');
    Route::put('/hero', [HeroBannerController::class, 'update'])->name('hero.update');

    // About Us
    Route::get('/about', [AboutSectionController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutSectionController::class, 'update'])->name('about.update');

    // Why Chalkbyte (Features)
    Route::put('/features/section', [FeatureController::class, 'updateSection'])->name('features.section.update');
    Route::patch('/features/{feature}/toggle-status', [FeatureController::class, 'toggleStatus'])->name('features.toggle-status');
    Route::resource('features', FeatureController::class)->except(['show']);

    // Vision and Mission
    Route::get('/vision-mission', [VisionMissionController::class, 'edit'])->name('vision-mission.edit');
    Route::put('/vision-mission', [VisionMissionController::class, 'update'])->name('vision-mission.update');

    // Student Reviews (Testimonials)
    Route::patch('/testimonials/{testimonial}/toggle-status', [TestimonialController::class, 'toggleStatus'])->name('testimonials.toggle-status');
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    // FAQs
    Route::put('/faqs/section', [FaqController::class, 'updateSection'])->name('faqs.section.update');
    Route::patch('/faqs/{faq}/toggle-status', [FaqController::class, 'toggleStatus'])->name('faqs.toggle-status');
    Route::resource('faqs', FaqController::class)->except(['show']);

    // Contact Enquiries
    Route::get('/enquiries/export', [ContactEnquiryController::class, 'exportCsv'])->name('enquiries.export');
    Route::get('/enquiries', [ContactEnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/{enquiry}', [ContactEnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('/enquiries/{enquiry}/status', [ContactEnquiryController::class, 'updateStatus'])->name('enquiries.update-status');
    Route::patch('/enquiries/{enquiry}/toggle-read', [ContactEnquiryController::class, 'toggleRead'])->name('enquiries.toggle-read');
    Route::delete('/enquiries/{enquiry}', [ContactEnquiryController::class, 'destroy'])->name('enquiries.destroy');
});

// Standard dashboard alias
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Existing / Legacy Working Routes (Preserved)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/legacy-dashboard', [LegacyDashboardController::class, 'index'])->name('legacy.dashboard');
    Route::get('/plots', [PlotController::class, 'index'])->name('plots.index');
    Route::get('/plots/{plot}', [PlotController::class, 'show'])->name('plots.show');
    Route::get('/plots/{plot}/edit', [PlotController::class, 'edit'])->name('plots.edit');
    Route::put('/plots/{plot}', [PlotController::class, 'update'])->name('plots.update');
    Route::patch('/plots/{plot}/status', [PlotController::class, 'updateStatus'])->name('plots.update-status');
});
