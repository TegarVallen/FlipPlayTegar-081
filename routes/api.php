<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FlipPlay API
|--------------------------------------------------------------------------
*/

// CRUD Media. parameters() memastikan URL memakai /media/{media} (bukan /media/{medium}).
Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);

// Pengguna (baca saja)
Route::apiResource('users', UserController::class)->only(['index', 'show']);

// Custom action: koleksi media milik pengguna (relasi many-to-many)
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

/*
|--------------------------------------------------------------------------
| Route bawaan starter Codelab perpustakaan (tidak dipakai FlipPlay)
|--------------------------------------------------------------------------
*/
Route::apiResource('books', BookController::class);
Route::apiResource('members', MemberController::class);
