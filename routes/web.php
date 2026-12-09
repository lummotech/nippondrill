<?php

use App\Http\Controllers\Admin\BasicWordAdminController;
use App\Http\Controllers\Admin\KanjiAdminController;
use App\Http\Controllers\Admin\KotobaAdminController;
use App\Http\Controllers\Admin\ModuleSettingController;
use App\Http\Controllers\Auth\DevLoginController;
use App\Http\Controllers\HiraganaKatakanaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KanjiController;
use App\Http\Controllers\KotobaController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Public Learning Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware('module.active:hiragana-katakana')->group(function (): void {
    Route::get('/hiragana-katakana', [HiraganaKatakanaController::class, 'index'])->name('hiragana-katakana.index');
    Route::get('/hiragana-katakana/mengingat', [HiraganaKatakanaController::class, 'mengingat'])->name('hiragana-katakana.mengingat');
    Route::get('/hiragana-katakana/baca-kata', [HiraganaKatakanaController::class, 'bacaKata'])->name('hiragana-katakana.baca-kata');
    Route::get('/hiragana-katakana/baca-kata/batch', [HiraganaKatakanaController::class, 'bacaKataBatch'])->name('hiragana-katakana.baca-kata.batch');
});

Route::middleware('module.active:kanji')->group(function (): void {
    Route::get('/kanji', [KanjiController::class, 'index'])->name('kanji.index');
    Route::get('/kanji/list', [KanjiController::class, 'list'])->name('kanji.list');
    Route::get('/kanji/stroke', [KanjiController::class, 'stroke'])->name('kanji.stroke');
    Route::get('/kanji/hafalan', [KanjiController::class, 'hafalan'])->name('kanji.hafalan');
    Route::get('/kanji/hafalan/batch', [KanjiController::class, 'hafalanBatch'])->name('kanji.hafalan.batch');
    Route::get('/kanji/menulis', [KanjiController::class, 'menulis'])->name('kanji.menulis');
    Route::get('/kanji/menulis/batch', [KanjiController::class, 'menulisBatch'])->name('kanji.menulis.batch');
});

Route::middleware('module.active:kotoba')->group(function (): void {
    Route::get('/kotoba', [KotobaController::class, 'index'])->name('kotoba.index');
    Route::get('/kotoba/list', [KotobaController::class, 'list'])->name('kotoba.list');
    Route::get('/kotoba/audio/{kotoba}', [KotobaController::class, 'audio'])->name('kotoba.audio');
    Route::get('/kotoba/latihan', [KotobaController::class, 'latihan'])->name('kotoba.latihan');
    Route::get('/kotoba/latihan/batch', [KotobaController::class, 'latihanBatch'])->name('kotoba.latihan.batch');
    Route::get('/kotoba/susun-kata', [KotobaController::class, 'susunKata'])->name('kotoba.susun-kata');
    Route::get('/kotoba/susun-kata/batch', [KotobaController::class, 'susunKataBatch'])->name('kotoba.susun-kata.batch');
});

// Dev-Only Authentication
Route::get('/login', [DevLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [DevLoginController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/logout', [DevLoginController::class, 'logout'])->middleware('auth')->name('logout');

// Dev Admin Panel
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.basic-words.index'))->name('dashboard');
    Route::patch('/modules/{slug}/status', [ModuleSettingController::class, 'updateStatus'])->name('modules.status');

    Route::get('/baca-kata', [BasicWordAdminController::class, 'index'])->name('basic-words.index');
    Route::post('/baca-kata', [BasicWordAdminController::class, 'store'])->name('basic-words.store');
    Route::get('/baca-kata/template', [BasicWordAdminController::class, 'downloadTemplate'])->name('basic-words.template');
    Route::post('/baca-kata/import', [BasicWordAdminController::class, 'import'])->name('basic-words.import');
    Route::put('/baca-kata/{basicWord}', [BasicWordAdminController::class, 'update'])->name('basic-words.update');
    Route::patch('/baca-kata/{basicWord}/toggle', [BasicWordAdminController::class, 'toggleActive'])->name('basic-words.toggle');
    Route::delete('/baca-kata/{basicWord}', [BasicWordAdminController::class, 'destroy'])->name('basic-words.destroy');

    Route::get('/kanji', [KanjiAdminController::class, 'index'])->name('kanji.index');
    Route::post('/kanji', [KanjiAdminController::class, 'store'])->name('kanji.store');
    Route::get('/kanji/template', [KanjiAdminController::class, 'downloadTemplate'])->name('kanji.template');
    Route::post('/kanji/import', [KanjiAdminController::class, 'import'])->name('kanji.import');
    Route::put('/kanji/{kanji}', [KanjiAdminController::class, 'update'])->name('kanji.update');
    Route::patch('/kanji/{kanji}/toggle', [KanjiAdminController::class, 'toggleActive'])->name('kanji.toggle');
    Route::delete('/kanji/{kanji}', [KanjiAdminController::class, 'destroy'])->name('kanji.destroy');

    Route::get('/kotoba', [KotobaAdminController::class, 'index'])->name('kotoba.index');
    Route::post('/kotoba', [KotobaAdminController::class, 'store'])->name('kotoba.store');
    Route::get('/kotoba/template', [KotobaAdminController::class, 'downloadTemplate'])->name('kotoba.template');
    Route::post('/kotoba/import', [KotobaAdminController::class, 'import'])->name('kotoba.import');
    Route::put('/kotoba/{kotoba}', [KotobaAdminController::class, 'update'])->name('kotoba.update');
    Route::patch('/kotoba/{kotoba}/toggle', [KotobaAdminController::class, 'toggleActive'])->name('kotoba.toggle');
    Route::delete('/kotoba/{kotoba}', [KotobaAdminController::class, 'destroy'])->name('kotoba.destroy');
});

// Technical SEO
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
