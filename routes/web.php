<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\IssuanceController;


Route::get('/', function () {
    return view('welcome');
});


// Resource routes (automatic CRUD routes)
Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);
Route::resource('issuances', IssuanceController::class);