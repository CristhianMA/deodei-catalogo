<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalogo.index');
Route::get('/admin', [CatalogController::class, 'admin'])->name('catalogo.admin');
Route::get('/api/catalogo', [CatalogController::class, 'data'])->name('catalogo.data');

Route::put('/api/admin/settings', [CatalogController::class, 'updateSettings'])->name('admin.settings.update');
Route::post('/api/admin/products', [CatalogController::class, 'storeProduct'])->name('admin.products.store');
Route::put('/api/admin/products/{product}', [CatalogController::class, 'updateProduct'])->name('admin.products.update');
Route::patch('/api/admin/products/{product}/toggle', [CatalogController::class, 'toggleProduct'])->name('admin.products.toggle');
