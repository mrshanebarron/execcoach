<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CoachingController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\ContentController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [ContentController::class, 'about'])->name('about');
Route::get('/coaching', [CoachingController::class, 'index'])->name('coaching.index');
Route::get('/coaching/{slug}', [CoachingController::class, 'show'])->name('coaching.show');
Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('cases.index');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->name('cases.show');
Route::get('/booking', [ContentController::class, 'booking'])->name('booking');
Route::get('/blog', [ContentController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [ContentController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
Route::get('/privacy', [ContentController::class, 'privacy'])->name('privacy');
Route::get('/terms', [ContentController::class, 'terms'])->name('terms');
