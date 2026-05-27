<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::resource('projects', ProjectController::class);
Route::put('/projects/{project}/switch', [ProjectController::class, 'switch'])->name('projects.switch');

Route::prefix('wiki')->group(function () {
    Route::get('/{docType:slug}', [DocumentController::class, 'index'])->name('document.index');
    Route::post('/{docType:slug}', [DocumentController::class, 'store'])->name('document.store');
    Route::get('/{docType:slug}/create', [DocumentController::class, 'create'])->name('document.create');
    Route::get('/{docType:slug}/{document}', [DocumentController::class, 'show'])->name('document.show');
    Route::get('/{docType:slug}/{document}/edit', [DocumentController::class, 'edit'])->name('document.edit');
    Route::put('/{docType:slug}/{document}', [DocumentController::class, 'update'])->name('document.update');
    Route::delete('/{docType:slug}/{document}', [DocumentController::class, 'destroy'])->name('document.destroy');
});
