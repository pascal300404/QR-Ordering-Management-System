<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to welcome page
Route::get('/', function () {
    return redirect()->route('customer.welcome');
});

// --- CUSTOMER ROUTES (Mobile-First Web) ---
Route::prefix('menu')->group(function () {
    // Scan QR URL
    Route::get('/meja/{table}', [CustomerController::class, 'scanTable'])->name('customer.scan');
    
    // Welcome landing page
    Route::get('/welcome', [CustomerController::class, 'welcome'])->name('customer.welcome');
    
    // Product Detail
    Route::get('/product/{menu}', [CustomerController::class, 'productShow'])->name('customer.product');
    
    // Menu & Cart
    Route::get('/', [CustomerController::class, 'menu'])->name('customer.menu');
    Route::get('/cart', [CustomerController::class, 'cart'])->name('customer.cart');
    Route::post('/cart/add', [CustomerController::class, 'addToCart'])->name('customer.cart.add');
    Route::post('/cart/update', [CustomerController::class, 'updateCart'])->name('customer.cart.update');
    Route::post('/cart/remove', [CustomerController::class, 'removeFromCart'])->name('customer.cart.remove');
    
    // Checkout
    Route::get('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
    Route::post('/checkout', [CustomerController::class, 'placeOrder'])->name('customer.place-order');
    
    // Payment & Status
    Route::get('/order/{order_number}/payment', [CustomerController::class, 'paymentPage'])->name('customer.payment');
    Route::post('/order/{order_number}/payment', [CustomerController::class, 'uploadProof'])->name('customer.payment.upload');
    Route::get('/order/{order_number}/status', [CustomerController::class, 'orderStatus'])->name('customer.status');
});

// --- AUTHENTICATION ROUTES ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// --- ADMIN & SHARED ROUTES (Prefix: /admin) ---
Route::middleware(['auth', 'role:admin,manager'])->prefix('admin')->group(function () {
    // Menu CRUD
    Route::get('/menus', [AdminController::class, 'menusIndex'])->name('menus.index');
    Route::post('/menus', [AdminController::class, 'menusStore'])->name('menus.store');
    Route::post('/menus/{menu}/update', [AdminController::class, 'menusUpdate'])->name('menus.update');
    Route::delete('/menus/{menu}', [AdminController::class, 'menusDestroy'])->name('menus.destroy');
    Route::post('/menus/{menu}/toggle-status', [AdminController::class, 'menusToggleStatus'])->name('menus.toggle-status');



    // Sales Report
    Route::get('/reports/sales', [AdminController::class, 'salesReport'])->name('reports.sales');
});

// --- MANAGER-ONLY ADMIN PREFIX ROUTES ---
Route::middleware(['auth', 'role:manager'])->prefix('admin')->group(function () {
    // Category CRUD (input by Manager)
    Route::resource('categories', AdminController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/categories/{category}/update', [AdminController::class, 'updateCategory'])->name('categories.update-post');
});

// --- ADMIN-ONLY ROUTES (Prefix: /admin) ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Table Management
    Route::get('/tables', [AdminController::class, 'tablesIndex'])->name('tables.index');
    Route::post('/tables', [AdminController::class, 'tablesStore'])->name('tables.store');
    Route::post('/tables/{table}/update', [AdminController::class, 'tablesUpdate'])->name('tables.update');
    Route::delete('/tables/{table}', [AdminController::class, 'tablesDestroy'])->name('tables.destroy');

    // Kitchen Display System (KDS)
    Route::get('/kds', [AdminController::class, 'kdsIndex'])->name('admin.kds');
    Route::post('/kds/{order}/process', [AdminController::class, 'kdsProcess'])->name('admin.kds.process');
    Route::post('/kds/{order}/ready', [AdminController::class, 'kdsReady'])->name('admin.kds.ready');
    Route::post('/kds/{order}/complete', [AdminController::class, 'kdsComplete'])->name('admin.kds.complete');

    // Orders
    Route::get('/orders', [AdminController::class, 'ordersIndex'])->name('orders.index');
    Route::get('/orders/{order}', [AdminController::class, 'ordersShow'])->name('orders.show');
    Route::post('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/payment/verify', [AdminController::class, 'verifyPayment'])->name('orders.verify-payment');

    // Stock Management
    Route::get('/stock', [AdminController::class, 'stockIndex'])->name('admin.stock');
    Route::post('/stock/{ingredient}/decrement', [AdminController::class, 'stockDecrement'])->name('admin.stock.decrement');
});

// --- MANAGER-ONLY ROUTES (Prefix: /manager) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');

    // Ingredients CRUD
    Route::get('/ingredients', [ManagerController::class, 'ingredientsIndex'])->name('ingredients.index');
    Route::post('/ingredients', [ManagerController::class, 'ingredientsStore'])->name('ingredients.store');
    Route::post('/ingredients/{ingredient}/update', [ManagerController::class, 'ingredientsUpdate'])->name('ingredients.update');
    Route::delete('/ingredients/{ingredient}', [ManagerController::class, 'ingredientsDestroy'])->name('ingredients.destroy');

    // Recipe/Composition CRUD
    Route::get('/recipes', [ManagerController::class, 'recipesIndex'])->name('recipes.index');
    Route::post('/recipes', [ManagerController::class, 'recipesStore'])->name('recipes.store');
    Route::post('/recipes/{menu}', [ManagerController::class, 'recipesUpdate'])->name('recipes.update');

    // Pricing Recommendation Console
    Route::get('/pricing', [ManagerController::class, 'pricingIndex'])->name('pricing.index');
    Route::post('/pricing/adjust', [ManagerController::class, 'pricingAdjust'])->name('pricing.adjust');
    Route::get('/pricing/history', [ManagerController::class, 'pricingHistory'])->name('pricing.history');

    // Profit and Loss Analysis Report
    Route::get('/reports/profit', [ManagerController::class, 'profitReport'])->name('reports.profit');

    // Price Simulation
    Route::get('/simulation', [ManagerController::class, 'simulationIndex'])->name('simulation.index');
    Route::post('/simulation', [ManagerController::class, 'simulationCalculate'])->name('simulation.calculate');

    // Manager Notifications
    Route::get('/notifications', [ManagerController::class, 'notificationsIndex'])->name('manager.notifications');

    // Cafe Profile Settings (Excludes Manager Account)
    Route::get('/settings', [ManagerController::class, 'settingsShow'])->name('manager.settings');
    Route::post('/settings', [ManagerController::class, 'settingsUpdate'])->name('manager.settings.update');

    // Unified Account Management Console (Manager Profile + Cashiers CRUD)
    Route::get('/accounts', [ManagerController::class, 'accountsIndex'])->name('manager.accounts');
    Route::post('/accounts/manager', [ManagerController::class, 'managerUpdate'])->name('manager.accounts.update');
    Route::post('/accounts/cashier', [ManagerController::class, 'cashiersStore'])->name('cashiers.store');
    Route::post('/accounts/cashier/{user}/update', [ManagerController::class, 'cashiersUpdate'])->name('cashiers.update');
    Route::post('/accounts/cashier/{user}/toggle-status', [ManagerController::class, 'cashiersToggleStatus'])->name('cashiers.toggle-status');
    Route::delete('/accounts/cashier/{user}', [ManagerController::class, 'cashiersDestroy'])->name('cashiers.destroy');
});
