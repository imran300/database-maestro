<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;

Route::get('/', function () {
    return redirect()->route('database.index');
});

Route::resource('database', DatabaseController::class)->except(['show', 'edit', 'update']);
Route::post('database/test-connection', [DatabaseController::class, 'testConnection'])->name('database.test-connection');
Route::post('database/create-database', [DatabaseController::class, 'createDatabase'])->name('database.create-database');
