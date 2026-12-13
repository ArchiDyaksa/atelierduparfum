<?php

use App\Http\Controllers\FragranceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FragranceController::class, 'home'])->name('home');

Route::get('/wardrobe', [FragranceController::class, 'wardrobe'])->name('wardrobe');
Route::post('/wardrobe', [FragranceController::class, 'storePerfume'])->name('wardrobe.store');
Route::get('/wardrobe/{perfume}', [FragranceController::class, 'show'])->name('wardrobe.show');
Route::put('/wardrobe/{perfume}', [FragranceController::class, 'updatePerfume'])->name('wardrobe.update');
Route::put('/wardrobe/perfumes/{perfume}', [FragranceController::class, 'updatePerfume'])->name('wardrobe.update');
Route::delete('/wardrobe/perfumes/{perfume}', [FragranceController::class, 'destroyPerfume'])->name('wardrobe.destroy');

Route::get('/top-10', [FragranceController::class, 'topTen'])->name('top10');
Route::post('/top-10/swap', [FragranceController::class, 'swapTopTen'])->name('top10.swap');
Route::post('/top-10/{rank}', [FragranceController::class, 'updateTopTenRank'])->name('top10.update');
Route::delete('/top-10/{rank}', [FragranceController::class, 'removeTopTenRank'])->name('top10.remove');

Route::get('/layering', [FragranceController::class, 'layering'])->name('layering');
Route::post('/layering/analyze', [FragranceController::class, 'analyzeLayering'])->name('layering.analyze');
Route::post('/layering/save', [FragranceController::class, 'saveCombo'])->name('layering.save');
Route::delete('/layering/delete/{id}', [FragranceController::class, 'deleteCombo'])->name('layering.delete');

Route::get('/sotd', [FragranceController::class, 'sotd'])->name('sotd');
Route::post('/sotd', [FragranceController::class, 'storeSotd'])->name('sotd.store');
Route::post('/sotd/recommend', [FragranceController::class, 'recommendSotd'])->name('sotd.recommend');

Route::get('/notes', [FragranceController::class, 'notes'])->name('notes');

Route::get('/wishlist', [FragranceController::class, 'wishlist'])->name('wishlist');
Route::post('/wishlist', [FragranceController::class, 'storeWishlist'])->name('wishlist.store');
Route::put('/wishlist/{wishlist}', [FragranceController::class, 'updateWishlist'])->name('wishlist.update');
Route::get('/wishlist/{wishlist}/move-to-wardrobe', [FragranceController::class, 'moveToWardrobe'])->name('wishlist.move-to-wardrobe');
Route::delete('/wishlist/{wishlist}', [FragranceController::class, 'destroyWishlist'])->name('wishlist.destroy');

Route::get('/analytics', [FragranceController::class, 'analytics'])->name('analytics');

Route::post('/hero-video', [FragranceController::class, 'uploadHeroVideo'])->name('hero-video.upload');
