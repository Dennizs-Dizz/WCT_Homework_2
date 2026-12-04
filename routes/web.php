<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

Route::resource('books', BookController::class);
Route::get('/members', [MemberController::class, 'index'])->name('members.index');
