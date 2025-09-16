<?php

use Modules\News\Controllers\NewsController;
use Illuminate\Support\Facades\Route;
use Modules\News\Models\News_Setting;

// Main news listing page
Route::get(News_Setting::getLink(), [NewsController::class, 'News'])->name('news');

Route::get(News_Setting::getLink() . '/bieu-do', [NewsController::class, 'Charts'])->name('news.charts');
// News category page: tin-tuc/{category_slug}
Route::get(News_Setting::getLink() . '/{category_slug}', [NewsController::class, 'CategoryNews'])->name('news.category');

// News detail page: tin-tuc/{category_slug}/{news_slug}
Route::get(News_Setting::getLink() . '/{category_slug}/{news_slug}', [NewsController::class, 'Detail'])->name('news.detail');

// Comment submission route (requires authentication)
Route::post('/news/comment', [NewsController::class, 'submitComment'])
    ->name('news.comment.submit')
    ->middleware('auth');
Route::get('/huy-dang-ky-email', [NewsController::class, 'unsubscribe'])->name('admin.news-email.unsubscribe');
