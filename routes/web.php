<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('items');
});

// DataTables JSON
Route::get('/items', [ItemController::class, 'getItems'])->name('items.index');

// CRUD
Route::post('/items', [ItemController::class, 'store'])->name('items.store');
Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');
