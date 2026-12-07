<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('groups.index');
});

Route::resource('groups', GroupController::class)
    ->only(['index', 'create', 'store', 'show']);

Route::resource('groups.students', StudentController::class)
    ->only(['create', 'store', 'show'])
    ->scoped();
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
