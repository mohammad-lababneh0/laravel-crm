<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjectController;

Route::get('', function () {
    return view('/hi');
});

Route::get('clients/deleted-items', [ClientController::class, 'deletedItems'])->name('clients.deleted');

Route::patch('clients/{id}/restore', [ClientController::class, 'restore'])->name('clients.restore');
Route::get('projects/deleted-items', [ProjectController::class, 'deletedItems'])->name('projects.deleted');
Route::patch('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
Route::resource('clients', ClientController::class);
Route::resource('projects', ProjectController::class);
