<?php
// routes/web.php — LENGKAP dengan route orders.served

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    CategoryController,
    ProductController,
    TableController,
    OrderController,
    KitchenController,
    PaymentController,
    ReportController,
    SettingController,
    UserController,
};

Route::get('/', fn() => redirect()->route('dashboard'));

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'verified', 'role.redirect'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:view dashboard');

    // Users (admin only)
    Route::resource('users', UserController::class)
        ->middleware('role:admin');

    // Categories
    Route::resource('categories', CategoryController::class)
        ->middleware('permission:view categories');

    // Products
    Route::resource('products', ProductController::class)
        ->middleware('permission:view products');

    // Tables
    Route::resource('tables', TableController::class)
        ->middleware('permission:view tables');

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',              [OrderController::class, 'index'])->name('index');
        Route::get('/create',        [OrderController::class, 'create'])->name('create');
        Route::post('/',             [OrderController::class, 'store'])->name('store');
        Route::get('/{order}',       [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/edit',  [OrderController::class, 'edit'])->name('edit');
        Route::put('/{order}',       [OrderController::class, 'update'])->name('update');

        Route::post('/{order}/confirm',          [OrderController::class, 'confirm'])->name('confirm');
        Route::post('/{order}/cancel',           [OrderController::class, 'cancel'])->name('cancel');

        // ✅ BARU: waiter tandai order sudah diantar ke meja
        Route::post('/{order}/served',           [OrderController::class, 'markServed'])->name('served');

        Route::post('/{order}/add-item',         [OrderController::class, 'addItem'])->name('addItem');
        Route::delete('/{order}/item/{item}',    [OrderController::class, 'removeItem'])->name('removeItem');
    });

    // POS / Kasir
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/',                  [PaymentController::class, 'index'])->name('index');
        Route::get('/{order}',           [PaymentController::class, 'show'])->name('show');
        Route::post('/{order}/process',  [PaymentController::class, 'process'])->name('process');
        Route::get('/{order}/receipt',   [PaymentController::class, 'receipt'])->name('receipt');
        Route::get('/{order}/print',     [PaymentController::class, 'print'])->name('print');
    });

    // Kitchen
    Route::prefix('kitchen')->name('kitchen.')->group(function () {
        Route::get('/',                         [KitchenController::class, 'index'])->name('index');
        Route::post('/item/{item}/status',      [KitchenController::class, 'updateItemStatus'])->name('updateItem');
        Route::post('/order/{order}/ready',     [KitchenController::class, 'orderReady'])->name('orderReady');
    });

    // Laporan
    Route::prefix('reports')->name('reports.')->middleware('permission:view reports')->group(function () {
        Route::get('/sales',    [ReportController::class, 'sales'])->name('sales');
        Route::get('/products', [ReportController::class, 'products'])->name('products');
        Route::get('/daily',    [ReportController::class, 'daily'])->name('daily');
        Route::get('/export',   [ReportController::class, 'export'])->name('export');
        Route::get('/full', [ReportController::class, 'fullReport'])->name('full');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->middleware('role:admin')->group(function () {
        Route::get('/',  [SettingController::class, 'index'])->name('index');
        Route::post('/', [SettingController::class, 'update'])->name('update');
    });
});

// API internal
Route::middleware(['auth'])->prefix('api-internal')->name('api.')->group(function () {
    Route::get('/products',         [ProductController::class, 'apiList'])->name('products');
    Route::get('/tables/available', [TableController::class, 'apiAvailable'])->name('tables');
    Route::get('/orders/pending',   [OrderController::class, 'apiPending'])->name('orders.pending');
});