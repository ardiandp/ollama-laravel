<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ChatHistoryController as AdminChatHistoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\BenchmarkController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [HomeController::class, 'products'])->name('home.products');
Route::get('/artikel', [HomeController::class, 'articles'])->name('home.articles');

Route::view('/chat', 'chat.index');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', AdminProductController::class)
        ->except('show')
        ->parameters(['products' => 'product']);

    Route::resource('articles', AdminArticleController::class)
        ->except('show')
        ->parameters(['articles' => 'article']);

    Route::get('chat-histories', [AdminChatHistoryController::class, 'index'])->name('chat-histories.index');
    Route::get('chat-histories/{session}', [AdminChatHistoryController::class, 'show'])->name('chat-histories.show');
    Route::delete('chat-histories/{session}', [AdminChatHistoryController::class, 'destroy'])->name('chat-histories.destroy');
});

Route::get('/benchmark', [BenchmarkController::class, 'index'])->name('benchmark');
Route::get('/benchmark-table', [BenchmarkController::class, 'tableBenchmark'])->name('benchmark.table');
