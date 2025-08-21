<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;

use App\Http\Controllers\DatabasePerformanceController;

Route::get('/', function () {
    return redirect()->route('database.index');
});

Route::resource('database', DatabaseController::class)->except(['show', 'edit', 'update']);
Route::post('database/test-connection', [DatabaseController::class, 'testConnection'])->name('database.test-connection');
Route::post('database/create-database', [DatabaseController::class, 'createDatabase'])->name('database.create-database');
Route::post('database/{connection}/activate', [DatabaseController::class, 'activate'])->name('database.activate');
Route::post('database/{connection}/test', [DatabaseController::class, 'testExisting'])->name('database.test-existing');

// Advanced Database Operations
Route::get('database/sync', [DatabaseController::class, 'showSync'])->name('database.sync');
Route::post('database/sync', [DatabaseController::class, 'performSync'])->name('database.sync.perform');
Route::get('database/compare', [DatabaseController::class, 'showCompare'])->name('database.compare');
Route::post('database/compare', [DatabaseController::class, 'performCompare'])->name('database.compare.perform');
Route::get('database/backup', [DatabaseController::class, 'showBackup'])->name('database.backup');
Route::post('database/backup', [DatabaseController::class, 'performBackup'])->name('database.backup.perform');
Route::get('database/restore', [DatabaseController::class, 'showRestore'])->name('database.restore');
Route::post('database/restore', [DatabaseController::class, 'performRestore'])->name('database.restore.perform');
Route::get('database/query', [DatabaseController::class, 'showQuery'])->name('database.query');
Route::post('database/query', [DatabaseController::class, 'executeQuery'])->name('database.query.execute');
Route::get('database/schema', [DatabaseController::class, 'showSchema'])->name('database.schema');
Route::post('database/schema/get', [DatabaseController::class, 'getSchema'])->name('database.schema.get');
Route::post('database/schema/table', [DatabaseController::class, 'getTableStructure'])->name('database.schema.table');
Route::get('database/performance', [DatabasePerformanceController::class, 'index'])->name('database.performance');
Route::get('database/settings', [DatabaseController::class, 'showSettings'])->name('database.settings');
