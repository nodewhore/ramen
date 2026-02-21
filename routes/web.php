<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;



Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/dish/{slug}', [MenuController::class, 'dish'])->name('dish');
Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/_limits', function () {
    return response()->json([
        'post_max_size' => ini_get('post_max_size'),
        'upload_max_filesize' => ini_get('upload_max_filesize'),
    ]);
});