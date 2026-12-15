<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ListingController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ReportController;
use App\Http\Controllers\Public\SubscribeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/jobs', fn () => app(ListingController::class)(request(), 'job'))->name('jobs.index');
Route::get('/results', fn () => app(ListingController::class)(request(), 'result'))->name('results.index');
Route::get('/admit-card', fn () => app(ListingController::class)(request(), 'admit_card'))->name('admit-card.index');
Route::get('/answer-key', fn () => app(ListingController::class)(request(), 'answer_key'))->name('answer-key.index');
Route::get('/news', fn () => app(ListingController::class)(request(), 'news'))->name('news.index');
Route::get('/syllabus', fn () => app(ListingController::class)(request(), 'syllabus'))->name('syllabus.index');

Route::get('/jobs/{slug}', fn (string $slug) => app(PostController::class)->show('job', $slug))->name('jobs.show');
Route::get('/results/{slug}', fn (string $slug) => app(PostController::class)->show('result', $slug))->name('results.show');
Route::get('/admit-card/{slug}', fn (string $slug) => app(PostController::class)->show('admit_card', $slug))->name('admit-card.show');
Route::get('/answer-key/{slug}', fn (string $slug) => app(PostController::class)->show('answer_key', $slug))->name('answer-key.show');
Route::get('/news/{slug}', fn (string $slug) => app(PostController::class)->show('news', $slug))->name('news.show');
Route::get('/syllabus/{slug}', fn (string $slug) => app(PostController::class)->show('syllabus', $slug))->name('syllabus.show');

Route::get('/exam/{exam:slug}', [PostController::class, 'exam'])->name('exam.show');

Route::get('/page/{page:slug}', [PageController::class, 'show'])->name('pages.show');

Route::post('/subscribe', SubscribeController::class)->name('subscribe');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
