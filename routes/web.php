<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public route (redirect)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard/index', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('stock', StockEntryController::class);
    Route::resource('categories', CategoryController::class);
    Route::group(['middleware' => ['role:admin']], function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
    });

    Route::get('customers/due', [CustomerController::class, 'dueCustomers'])
        ->name('customers.due');

    Route::post('customers/{customer}/receive-payment',
        [CustomerController::class, 'receivePayment'])
        ->name('customers.receivePayment');

    Route::get('customers/{customer}/statement',
        [CustomerController::class, 'statement'])
        ->name('customers.statement');
});

/*
|--------------------------------------------------------------------------
| Breeze auth routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
