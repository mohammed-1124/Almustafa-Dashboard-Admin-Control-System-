<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CommitteeController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




//shared Routes
Route::middleware('auth')->group(function () {
  
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');


    
    Route::resource('books', BookController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
    // المسارات الأساسية
    Route::resource('gallery', GalleryController::class)->only(['index', 'destroy']);
    
    // مسارات التحكم الخاصة بالجدارية
    Route::patch('gallery/{id}/approve', [GalleryController::class, 'approve'])->name('gallery.approve');
    Route::patch('gallery/{id}/feature', [GalleryController::class, 'feature'])->name('gallery.feature');
    Route::resource('committees', CommitteeController::class);
});

require __DIR__.'/auth.php';
