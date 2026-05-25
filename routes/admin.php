<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\PromotionImportController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\PromotionTextController;
use App\Http\Controllers\Admin\ProductSyncController;

// Admin Routes
Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'usertype:1'])
    ->group(function () {

        // Dashboard
        Route::get('/', function () {
            return view('admin.customer.index');
        })->name('dashboard');

        // Customer Routes
        Route::prefix('customer')->name('customer.')->group(function () {
            Route::get('/', [CustomerController::class, 'index'])->name('index');
            Route::get('/api/list', [CustomerController::class, 'getList'])->name('api.list');
            Route::get('/report/{id}', [CustomerController::class, 'report'])->name('admin.customers.report');
            Route::get('/{id}', [CustomerController::class, 'show'])
                ->whereNumber('id')
                ->name('admin.customers.show');

            // Export routes
            Route::get('/report/{id}/export-excel', [CustomerController::class, 'exportExcel'])->name('customer.export.excel');
            Route::get('/report/{id}/export-pdf', [CustomerController::class, 'exportPdf'])->name('customer.export.pdf');

            Route::get('/{id}/history-orders', [CustomerController::class, 'historyOrders'])->name('customers.history-orders');
        });

        // Promotion Routes
        Route::prefix('promotion')->name('promotion.')->group(function () {
            // List và Create
            Route::get('/', [PromotionController::class, 'index'])->name('index');
            // Route::get('/create', [PromotionController::class, 'create'])->name('create');
            // Route::post('/store', [PromotionController::class, 'store'])->name('store');

            // Sync promotions
            Route::get('/sync-promotions', [PromotionImportController::class, 'syncPromotions'])->name('sync');

            // Update operations - sử dụng {id} (id tự tăng)
            Route::post('/{id}/display-status', [PromotionController::class, 'updateDisplayStatus'])->name('display-status');
            Route::post('/{id}/update-status', [PromotionController::class, 'updateStatus'])->name('update-status');

            // Detail - có thể dùng promotion_id hoặc id
            Route::get('/{id}/detail', [PromotionController::class, 'show'])->name('detail');


            // Delete - sử dụng {id} (id tự tăng)
            // Route::delete('/{id}', [PromotionController::class, 'destroy'])->name('destroy');
            // Route::get('/edit/{id}', [PromotionController::class, 'edit'])->name('edit');
            // Route::put('/update/{id}', [PromotionController::class, 'update'])->name('update');
        });

        Route::prefix('order')->name('order.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/export', [OrderController::class, 'export'])->name('export');
            Route::get('/{id}/detail/{source?}', [OrderController::class, 'detail'])->name('detail');
        });

        Route::prefix('feedback')->name('feedback.')->group(function () {
            Route::get('/', [FeedbackController::class, 'index'])->name('index');
            Route::get('/{id}', [FeedbackController::class, 'show'])->name('show');
            Route::post('/{id}/update-status', [FeedbackController::class, 'updateStatus'])->name('update-status');
        });

        // Account Management Routes
        Route::prefix('account')->name('account.')->group(function () {
            Route::get('/', function () {
                return view('admin.customer.account');
            })->name('index');
            Route::get('/api/list', [CustomerController::class, 'getCustomerAccounts'])->name('api.list');
            Route::post('/toggle-status/{id}', [CustomerController::class, 'toggleAccountStatus'])->name('toggle-status');
            Route::post('/reset-password/{id}', [CustomerController::class, 'resetPassword'])->name('reset-password');
        });

        //Promotion Text Routes
        Route::prefix('promotion-text')->name('promotion-text.')->group(function () {
            Route::get('/', [PromotionTextController::class, 'index'])->name('index');
            Route::get('/create', [PromotionTextController::class, 'create'])->name('create');
            Route::post('/store', [PromotionTextController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PromotionTextController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [PromotionTextController::class, 'update'])->name('update');
            Route::post('/{id}/delete', [PromotionTextController::class, 'destroy'])->name('destroy');
        });

        // Product Routes
        Route::prefix('product')->name('product.')->group(function () {
            Route::get('/', [ProductSyncController::class, 'index'])->name('index');
            Route::get('/api/list', [ProductSyncController::class, 'getListForAdmin'])->name('api.list');
            Route::get('/export', [ProductSyncController::class, 'exportProducts'])->name('export');
            Route::get('/{id}/edit-detail', [ProductSyncController::class, 'editDetail'])->name('edit-detail');
            Route::post('/{id}/update-detail', [ProductSyncController::class, 'updateDetail'])->name('update-detail');
            Route::get('/api/categories', [ProductSyncController::class, 'getCategories'])->name('api.categories');
            Route::post('/bulk-toggle-category', [ProductSyncController::class, 'bulkToggleByCategory'])->name('bulk-toggle-category');
            Route::post('/{id}/toggle-app', [ProductSyncController::class, 'toggleAppVisibility'])->name('toggle-app');

            // Product sort order
            Route::get('/sort-order', [ProductSyncController::class, 'sortOrderIndex'])->name('sort-order');
            Route::get('/api/products-by-category', [ProductSyncController::class, 'getProductsByCategory'])->name('api.products-by-category');
            Route::post('/api/save-sort-order', [ProductSyncController::class, 'saveSortOrder'])->name('api.save-sort-order');
        });

        Route::get('/sync-products', [ProductSyncController::class, 'syncProducts'])->name('sync-products');
    });
