<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\FinancialReportController;

Route::get('/', function () {
    return redirect()->route('login');
});


// Authentication Routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products

    Route::get('products/trash', [ProductController::class, 'trash'])->name('products.trash');
    Route::get('products/print-barcode', [ProductController::class, 'printBarcode'])->name('products.print-barcode');
    Route::post('products/print-labels', [ProductController::class, 'printLabels'])->name('products.print-labels');
    Route::get('products/{product}/print-label', [ProductController::class, 'printSingleLabel'])->name('products.print-single-label');
  // AJAX Routes
    Route::get('api/products/search-barcode', [ProductController::class, 'searchByBarcode'])->name('products.search-barcode');
    Route::get('api/products/{id}/details', [ProductController::class, 'getProductDetails'])->name('products.details');
    Route::resource('products', ProductController::class);
    // Categories
    
    Route::get('categories/trash', [CategoryController::class, 'trash'])->name('categories.trash');
    Route::post('categories/{category}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{category}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.force-delete');
Route::resource('categories', CategoryController::class);
    // Users
    
    Route::get('users/trash', [UserController::class, 'trash'])->name('users.trash');
    Route::post('users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{user}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');
Route::resource('users', UserController::class);
    // Payment Methods
    
    Route::get('payment-methods/trash', [PaymentMethodController::class, 'trash'])->name('payment-methods.trash');
    Route::post('payment-methods/{paymentMethod}/restore', [PaymentMethodController::class, 'restore'])->name('payment-methods.restore');
    Route::delete('payment-methods/{paymentMethod}/force-delete', [PaymentMethodController::class, 'forceDelete'])->name('payment-methods.force-delete');
Route::resource('payment-methods', PaymentMethodController::class);
    // Stock Movements
    
    Route::get('stock-movements/bulk', [StockMovementController::class, 'bulk'])->name('stock-movements.bulk');
    Route::post('stock-movements/bulk-store', [StockMovementController::class, 'bulkStore'])->name('stock-movements.bulk-store');
Route::resource('stock-movements', StockMovementController::class);
    // Kasir/Cashier
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/add-to-cart', [KasirController::class, 'addToCart'])->name('kasir.add-to-cart');
    Route::post('/kasir/update-cart', [KasirController::class, 'updateCart'])->name('kasir.update-cart');
    Route::post('/kasir/remove-from-cart', [KasirController::class, 'removeFromCart'])->name('kasir.remove-from-cart');
    Route::post('/kasir/clear-cart', [KasirController::class, 'clearCart'])->name('kasir.clear-cart');
    Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');
    Route::get('/kasir/search-product', [KasirController::class, 'searchProduct'])->name('kasir.search-product');
    Route::get('/kasir/get-totals', [KasirController::class, 'getTotals'])->name('kasir.get-totals');
    Route::get('/kasir/print-receipt/{transactionCode}', [KasirController::class, 'printReceipt'])->name('kasir.print-receipt');

    // Transaction History
    Route::get('/transaction-history', [TransactionHistoryController::class, 'index'])->name('transaction-history.index');
    Route::get('/transaction-history/print-report', [TransactionHistoryController::class, 'printReport'])->name('transaction-history.print-report');
    Route::get('/transaction-history/export-excel', [TransactionHistoryController::class, 'exportExcel'])->name('transaction-history.export-excel');
    Route::get('/transaction-history/{transaction}', [TransactionHistoryController::class, 'show'])
        ->whereNumber('transaction')
        ->name('transaction-history.show');
    Route::get('/transaction-history/{transaction}/print-receipt', [TransactionHistoryController::class, 'printReceipt'])
        ->whereNumber('transaction')
        ->name('transaction-history.print-receipt');

    // Financial Report
    Route::get('/financial-report', [FinancialReportController::class, 'index'])->name('financial-report.index');
    Route::get('/financial-report/print', [FinancialReportController::class, 'print'])->name('financial-report.print');
});
