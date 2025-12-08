<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FictionController;

/*
Route::get('/about', function () {
    return view('about');
});
*/

Route::get('/', [FictionController::class, 'home'])->name('home');
Route::get('/create', [FictionController::class, 'create'])->name('fictions.create');
Route::get('/fictions', [FictionController::class, 'index'])->name('fictions.index');
Route::get('/fictions/{fiction}', [FictionController::class, 'show'])->name('fictions.show');
Route::get('/create', [FictionController::class, 'create'])->name('fictions.create');
Route::post('/fictions', [FictionController::class, 'store'])->name('fictions.store');
Route::delete('/fictions/{fiction}', [FictionController::class, 'destroy'])->name('fictions.destroy');













































