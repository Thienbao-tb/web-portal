<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ContractController;
use App\Http\Controllers\Customer\InvoiceController;
use App\Http\Controllers\Customer\SupportController;
use App\Http\Controllers\Customer\FeedbackController;
use App\Http\Controllers\Customer\HistoryController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\PromotionController;
use App\Http\Controllers\Customer\PromotionText;

// sustomer.php
/*
| Customer Routes
|--------------------------------------------------------------------------
| Routes for customer dashboard and customer-specific features
| All routes require authentication and customer role
*/

Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'usertype:2'])
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/stats', [DashboardController::class, 'getStats'])->name('stats');
        Route::get('/api/recent-orders', [DashboardController::class, 'getRecentOrders'])->name('api.recent-orders');

        // Profile Management
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [ProfileController::class, 'index'])->name('index');
            Route::put('/', [ProfileController::class, 'update'])->name('update');
            Route::put('/password', [ProfileController::class, 'updatePassword'])->name('update-password');
        });

        // Products (View Only)
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/api/list', [ProductController::class, 'getProducts'])->name('api.list');
            Route::get('/{id}', [ProductController::class, 'show'])->name('show');
            Route::get('/search', [ProductController::class, 'search'])->name('search');
        });

        // Frequent Products API Proxy
        Route::get('/api/frequent-products', [HistoryController::class, 'getFrequentProducts'])->name('api.frequent-products');

        // Orders (View Own Orders)
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/api/list', [OrderController::class, 'getOrders'])->name('api.list');
            Route::get('/api/{id}/detail', [OrderController::class, 'getOrderDetailJson'])->name('api.detail');
            Route::get('/{id}/detail/{source?}', [OrderController::class, 'detail'])->name('detail');
            Route::get('/{id}/edit', [OrderController::class, 'editTempOrder'])->name('edit');
            Route::put('/{id}', [OrderController::class, 'update'])->name('update');
            Route::get('/{id}', [OrderController::class, 'show'])->name('show');
            Route::post('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        });

        Route::prefix('cart')->name('cart.')->group(function () {
            Route::get('/', [CartController::class, 'view'])->name('view');
        });

        // Contracts (View Own Contracts)
        Route::prefix('contracts')->name('contracts.')->group(function () {
            Route::get('/', [ContractController::class, 'index'])->name('index');
            Route::get('/api/list', [ContractController::class, 'getContracts'])->name('api.list');
            Route::get('/{id}', [ContractController::class, 'show'])->name('show');
            Route::get('/{id}/pdf', [ContractController::class, 'downloadPdf'])->name('download-pdf');
        });

        // Invoices (View Own Invoices)
        Route::prefix('invoices')->name('invoices.')->group(function () {
            Route::get('/', [InvoiceController::class, 'index'])->name('index');
            Route::get('/api/list', [InvoiceController::class, 'getInvoices'])->name('api.list');
            Route::get('/api/tab-data', [InvoiceController::class, 'getTabData'])->name('api.tab-data');
            Route::get('/api/summary', [InvoiceController::class, 'getSummary'])->name('api.summary');
            Route::get('/{id}', [InvoiceController::class, 'show'])->name('show');
            Route::get('/{id}/pdf', [InvoiceController::class, 'downloadPdf'])->name('download-pdf');
        });

        // Support Tickets
        Route::prefix('support')->name('support.')->group(function () {
            Route::get('/', [SupportController::class, 'index'])->name('index');
            Route::get('/api/list', [SupportController::class, 'getTickets'])->name('api.list');
            Route::get('/create', [SupportController::class, 'create'])->name('create');
            Route::post('/', [SupportController::class, 'store'])->name('store');
            Route::get('/{id}', [SupportController::class, 'show'])->name('show');
            Route::post('/{id}/reply', [SupportController::class, 'reply'])->name('reply');
        });

        // Feedback
        Route::prefix('feedback')->name('feedback.')->group(function () {
            Route::get('/', [FeedbackController::class, 'index'])->name('index');
            Route::post('/', [FeedbackController::class, 'store'])->name('store');
        });

        // Activity History
        Route::prefix('history')->name('history.')->group(function () {
            Route::get('/', [HistoryController::class, 'index'])->name('index');
            Route::get('/api/list', [HistoryController::class, 'getHistory'])->name('api.list');
        });

        // Notifications (Web)
        Route::prefix('notifications')->name('notifications.')->group(function () {
            // View page
            Route::get('/page', [NotificationController::class, 'page'])->name('page');

            // API endpoints
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
            Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
            Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
            Route::post('/delete-all-read', [NotificationController::class, 'deleteAllRead'])->name('delete-all-read');
            Route::post('/{id}/delete', [NotificationController::class, 'destroy'])->name('destroy');
        });

        // Promotions (Web)
        Route::prefix('promotions')->name('promotions.')->group(function () {
            Route::get('/', [PromotionController::class, 'index'])->name('index');
            Route::get('/{id}/detail', [PromotionController::class, 'detail'])->name('detail');
        });

        // Promotion Text (Web)
        Route::prefix('promotion-text')->name('promotion-text.')->group(function () {
            Route::get('/', [PromotionText::class, 'index'])->name('index');
            Route::get('/{id}', [PromotionText::class, 'show'])->name('show');
        });
    });

Route::post('/customer/change-password', [AuthController::class, 'changePassword'])->middleware('auth');
Route::post('/auth/device-token', [AuthController::class, 'updateDeviceToken'])->middleware('auth');
Route::delete('/auth/device-token', [AuthController::class, 'removeDeviceToken'])->middleware('auth');
Route::get('/auth/device-tokens', [AuthController::class, 'getDeviceTokens'])->middleware('auth');
