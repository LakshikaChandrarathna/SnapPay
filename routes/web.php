<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', fn() => view('dashboard'))->name('dashboard');

// Standalone Placeholder View Routes for matching navigation targets
Route::get('/products', fn() => view('products.index'))->name('products.index');
Route::get('/adjustments', fn() => view('adjustments.index'))->name('adjustments.index');
Route::get('/quotations', fn() => view('quotations.index'))->name('quotations.index');
Route::get('/purchases', fn() => view('purchases.index'))->name('purchases.index');
Route::get('/sales', fn() => view('sales.index'))->name('sales.index');
Route::get('/returns', fn() => view('returns.index'))->name('returns.index');
Route::get('/expenses', fn() => view('expenses.index'))->name('expenses.index');

// People Dropdown Targets
Route::get('/customers', fn() => view('people.customers'))->name('customers.index');
Route::get('/suppliers', fn() => view('people.suppliers'))->name('suppliers.index');
Route::get('/users', fn() => view('people.users'))->name('users.index');

// Reports Dropdown Targets
Route::get('/reports/sales', fn() => view('reports.sales'))->name('reports.sales');
Route::get('/reports/profit', fn() => view('reports.profit'))->name('reports.profit');
Route::get('/reports/stock', fn() => view('reports.stock'))->name('reports.stock');

Route::get('/settings', fn() => view('settings.index'))->name('settings.index');


Route::get('/products', [ProductController::class, 'allproduct']);
Route::get('/products/addproduct', [ProductController::class, 'addproduct']);
Route::get('/products/brands', [ProductController::class, 'brands']);
Route::get('/products/categories', [ProductController::class, 'categories']);
Route::get('/products/print-barcodes', [ProductController::class, 'printbarcodes']);
Route::get('/products/units', [ProductController::class, 'units']);