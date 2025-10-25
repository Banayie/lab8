<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class);

use App\Http\Controllers\StudentController;
Route::get('/students', [StudentController::class, 'index']);

use App\Http\Controllers\QueryController;

Route::get('/queries', [QueryController::class, 'index'])->name('queries.index');
