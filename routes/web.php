<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/layanan', [PageController::class, 'services'])->name('services');
Route::get('/portofolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/berita', [PageController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PageController::class, 'showNews'])->name('news.show');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::post('/admin/logout', [AuthController::class, 'destroy'])->middleware('admin')->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('articles', ArticleController::class)->except(['show']);
    Route::get('company', [CompanyProfileController::class, 'edit'])->name('company.edit');
    Route::put('company', [CompanyProfileController::class, 'update'])->name('company.update');
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::get('projects/report/pdf', [ProjectController::class, 'downloadReport'])->name('projects.report.download');
    Route::get('projects/report', [ProjectController::class, 'report'])->name('projects.report');
    Route::resource('projects', ProjectController::class)->except(['show']);
});

// Maksimal 5 pesan per menit per IP untuk mencegah spam.
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
