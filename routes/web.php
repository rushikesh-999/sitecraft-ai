<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\BusinessFileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\WebsiteGenerationController;
use App\Http\Controllers\WebsiteSectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/websites', [DashboardController::class, 'websites'])->name('websites.index');
Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');

Route::get('/business/create', [BusinessController::class, 'create'])->name('businesses.create');
Route::post('/businesses', [BusinessController::class, 'store'])->name('businesses.store');
Route::get('/businesses/{business}', [BusinessController::class, 'show'])->name('businesses.show');
Route::get('/businesses/{business}/edit', [BusinessController::class, 'edit'])->name('businesses.edit');
Route::put('/businesses/{business}', [BusinessController::class, 'update'])->name('businesses.update');
Route::delete('/businesses/{business}', [BusinessController::class, 'destroy'])->name('businesses.destroy');

Route::post('/businesses/{business}/files', [BusinessFileController::class, 'store'])->name('businesses.files.store');
Route::delete('/businesses/{business}/files/{file}', [BusinessFileController::class, 'destroy'])->name('businesses.files.destroy');

Route::post('/businesses/{business}/research', [WebsiteGenerationController::class, 'research'])->name('businesses.research');
Route::post('/businesses/{business}/resolve', [WebsiteGenerationController::class, 'resolveClarifications'])->name('businesses.resolve');
Route::post('/businesses/{business}/generate', [WebsiteGenerationController::class, 'generate'])->name('businesses.generate');

Route::get('/websites/{website}', [WebsiteController::class, 'show'])->name('websites.show');
Route::put('/websites/{website}', [WebsiteController::class, 'update'])->name('websites.update');
Route::delete('/websites/{website}', [WebsiteController::class, 'destroy'])->name('websites.destroy');
Route::post('/websites/{website}/regenerate', [WebsiteController::class, 'regenerate'])->name('websites.regenerate');
Route::post('/websites/{website}/publish', [WebsiteController::class, 'publish'])->name('websites.publish');
Route::post('/websites/{website}/unpublish', [WebsiteController::class, 'unpublish'])->name('websites.unpublish');

Route::put('/websites/{website}/sections/{section}', [WebsiteSectionController::class, 'update'])->name('websites.sections.update');
Route::post('/websites/{website}/sections/{section}/regenerate', [WebsiteSectionController::class, 'regenerate'])->name('websites.sections.regenerate');

Route::get('/sites/{slug}', [PublicSiteController::class, 'show'])->name('sites.public');