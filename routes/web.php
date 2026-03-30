<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DramaController;

// Main pages
Route::get('/', [DramaController::class, 'index'])->name('home');
Route::get('/search', [DramaController::class, 'search'])->name('search');
Route::get('/popular', [DramaController::class, 'popular'])->name('popular');
Route::get('/top-rated', [DramaController::class, 'topRated'])->name('top-rated');
Route::get('/ongoing', [DramaController::class, 'ongoing'])->name('ongoing');
Route::get('/completed', [DramaController::class, 'completed'])->name('completed');

// Genres
Route::get('/genres', [DramaController::class, 'genres'])->name('genres');
Route::get('/genre/{genreId}', [DramaController::class, 'genre'])->name('genre');

// TMDB Drama (main content)
Route::get('/drama/{id}', [DramaController::class, 'show'])->name('drama.show');
Route::get('/drama/{id}/season/{seasonNum}', [DramaController::class, 'season'])->name('drama.season');
Route::get('/drama/{id}/season/{seasonNum}/episode/{episodeNum}', [DramaController::class, 'watch'])->name('drama.watch');

// Dramabox short dramas
Route::get('/short/{bookId}', [DramaController::class, 'dramaboxShow'])->name('short.show');
Route::get('/short/{bookId}/watch/{episode}', [DramaController::class, 'dramaboxWatch'])->name('short.watch');
