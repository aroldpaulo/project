<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerAuth;
use App\Http\Controllers\CashierAuth;
use App\Http\Controllers\AdminAuth;
use App\Http\Controllers\AdminUser; 
use App\Http\Controllers\PendingOrdersController;
use App\Http\Controllers\CompletedOrdersController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\custWalletController;
use App\Http\Controllers\CustomerWalletController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. HOME PAGE (Accessible to everyone)
// =========================================================================
Route::get('/', [CustomerAuth::class, 'showLogin'])->name('home');


// =========================================================================
// 2. PUBLIC AUTHENTICATION ROUTES (Login/Register Forms - Guest Only)
// =========================================================================
Route::middleware('guest')->group(function () { 
    
    // --- Customer Authentication ---
    Route::post('/customer/register', [CustomerAuth::class, 'register'])->name('customer.register'); 
    Route::post('/customer/login', [CustomerAuth::class, 'login'])->name('customer.login');

    // Custom Admin-Mediated Password Request 
    Route::post('/customer/password/request', [CustomerAuth::class, 'requestPasswordReset'])
        ->name('customer.password.request');

    // --- Staff Authentication ---
    Route::get('/cashier/login/form', [CashierAuth::class, 'showLoginForm'])->name('cashier.login.form');
    // Corrected the method reference for Cashier login
    Route::post('/cashier/login', [CashierAuth::class, 'login'])->name('cashier.login');
    // Corrected the method reference for Admin login
    Route::post('/admin/login', [AdminAuth::class, 'login'])->name('admin.login');
});


// =========================================================================
// 3. PROTECTED ROUTES (Requires Authentication)
// =========================================================================

// --- Customer Protected Routes ---
Route::middleware(['auth', 'role:Customer'])->prefix('customer')->name('customer.')->group(function () {
    
    // Dashboard: 'customer.dashboard'
    Route::get('/dashboard', function () {
        return view('customer.dashboard');
    })->name('dashboard');

    Route::get('/menu', [CustomerMenuController::class, 'index'])->name('menu');
    Route::post('/order/process', [CustomerMenuController::class, 'processOrder'])->name('order.process');
    Route::post('/order/cancel', [CustomerMenuController::class, 'cancelOrder'])->name('order.cancel');
    Route::get('/orders', [CustomerMenuController::class, 'customerOrders'])->name('orders');

    Route::get('/customer_wallet', [custWalletController::class, 'index'])->name('wallet.index');
    Route::post('/customer_wallet/find', [custWalletController::class, 'find'])->name('wallet.find');
    Route::post('/customer_wallet/select', [custWalletController::class, 'select'])->name('wallet.select');
    Route::post('/customer_wallet/topup', [custWalletController::class, 'topup'])->name('wallet.topup');
    Route::post('/customer_wallet/clear', [custWalletController::class, 'clear'])->name('wallet.clear'); 
    
    Route::post('/wallet/request', [CustomerWalletController::class, 'requestTopup'])
         ->name('wallet.request_topup');
    Route::get('/account', [CustomerWalletController::class, 'index'])->name('account');
    Route::get('/wallet/history', [CustomerWalletController::class, 'showHistory'])->name('wallet.history');

    // Account View: 'customer.account'
    Route::get('/customer/account', [CustomerWalletController::class, 'index'])->name('account');    
    // Profile Update: 'customer.profile.update' (Handles details, picture, AND optional password change)
    Route::put('/profile/update', [CustomerAuth::class, 'updateProfile'])->name('profile.update'); 

    // Logout: 'customer.logout'
    Route::post('/logout', [CustomerAuth::class, 'logout'])->name('logout');

}); 

// --- Cashier Protected Routes ---
Route::middleware(['auth', 'role:Cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    
    // Dashboard: 'cashier.dashboard'
    Route::get('/dashboard', [CashierAuth::class, 'index'])->name('dashboard');

    Route::get('/pending_orders', [PendingOrdersController::class, 'index'])->name('pending_orders.index');
    Route::post('/pending_orders/{id}/complete', [PendingOrdersController::class, 'complete'])->name('pending_orders.complete');
    Route::get('/completed_orders', [CompletedOrdersController::class, 'index'])->name('completed_orders.index');

    Route::get('/customer_wallet', [custWalletController::class, 'index'])->name('wallet.index');
    Route::post('/customer_wallet/find', [custWalletController::class, 'find'])->name('wallet.find');
    Route::post('/customer_wallet/select', [custWalletController::class, 'select'])->name('wallet.select');
    Route::post('/customer_wallet/topup', [custWalletController::class, 'topup'])->name('wallet.topup');
    Route::post('/customer_wallet/clear', [custWalletController::class, 'clear'])->name('wallet.clear'); 

    Route::get('/settings', [CashierAuth::class, 'showAccount'])->name('settings'); // Resulting Name: 'cashier.account'

    Route::put('/profile/update', [CashierAuth::class, 'updateProfile'])->name('profile.update'); // Resulting Name: 'cashier.profile.update'
    // Logout: 'cashier.logout'

    Route::post('/approve', [custWalletController::class, 'approveRequest'])->name('wallet.approve_request');

    Route::delete('/decline', [custWalletController::class, 'declineRequest'])->name('wallet.decline_request');

    Route::post('/logout', [CashierAuth::class, 'logout'])->name('logout');
});

// --- Admin Protected Routes ---
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard: 'admin.dashboard'
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Menu Management Routes - USING AdminController
    Route::get('/menu', [AdminController::class, 'menu'])->name('menu');
    Route::post('/menu', [AdminController::class, 'storeMenuItem'])->name('menu.store');
    Route::put('/menu/{id}', [AdminController::class, 'updateMenuItem'])->name('menu.update');
    Route::delete('/menu/{id}', [AdminController::class, 'destroyMenuItem'])->name('menu.destroy');
    
    // Order Monitoring Routes - USING AdminController
    Route::get('/orders', [AdminController::class, 'orders'])->name('order');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update.status');
    Route::post('/orders/{id}/cancel', [AdminController::class, 'cancelOrder'])->name('orders.cancel');

    // User Management Routes - USING AdminUser controller
    Route::get('/manage-users', [AdminUser::class, 'index'])->name('manage.users');
    Route::post('/manage-users', [AdminUser::class, 'store'])->name('users.store');
    Route::delete('/manage-users/{user}', [AdminUser::class, 'destroy'])->name('users.destroy'); 
    Route::put('/manage-users/{user}', [AdminUser::class, 'update'])->name('users.update');

    // Logout: 'admin.logout' - USING AdminController
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});

// =========================================================================
// 4. GENERAL MENU AND ORDER ROUTES (For general use if needed)
// =========================================================================
Route::middleware(['auth'])->group(function () {
    // General menu routes (accessible by authenticated users)
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
});

Route::fallback(function () {
    return view('errors.404');
});