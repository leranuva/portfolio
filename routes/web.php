<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CalendlyWebhookController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadMagnetDownloadController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectDemoController;
use App\Http\Controllers\SitemapController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/contact-form', ContactFormController::class)->middleware('throttle:contact-submissions')->name('contact.form.submit');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/demos', [ProjectDemoController::class, 'index'])->name('demos.index');
Route::get('/demos/{demo}', [ProjectDemoController::class, 'show'])->whereNumber('demo')->name('demos.show');
Route::get('/demos/{demo}/media/{slot}', [ProjectDemoController::class, 'media'])->whereNumber('demo')->where('slot', 'cover|[0-9]+')->name('demos.media');
Route::get('/admin/project-demos/{demo}/preview/{slot}', [ProjectDemoController::class, 'preview'])->whereNumber('demo')->where('slot', 'cover|[0-9]+')->name('admin.demo-preview');
Route::view('/recursos/auditoria', 'pages.lead-magnet')->name('lead-magnet.auditoria');
Route::get('/recursos/auditoria/download', LeadMagnetDownloadController::class)->middleware('throttle:30,1')->name('lead-magnet.download');

Route::post('/webhooks/calendly', CalendlyWebhookController::class)
    ->middleware('throttle:calendly-webhooks')
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->name('webhooks.calendly');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', fn () => response(
    "User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml'),
    200,
    ['Content-Type' => 'text/plain']
))->name('robots');

Route::post('/contact', ContactController::class)->middleware('throttle:contact-submissions')->name('contact.store');
