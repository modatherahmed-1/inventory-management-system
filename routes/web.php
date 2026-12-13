<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;


// Welcome
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// Guest Routes
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

});


// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Inventory - Both Admin & Employee
    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');


    // Sales - Both Admin & Employee
    Route::resource('sales', SaleController::class)
        ->only(['index', 'create', 'store', 'show']);


    // Stock Movements - Both Admin & Employee
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['index', 'show']);


    // Customers - Both Admin & Employee (Create & Store Only)
    Route::resource('customers', CustomerController::class)
        ->only(['create', 'store']);


    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {

        // Categories
        Route::get('/categories/archived', [CategoryController::class, 'archived'])
            ->name('categories.archived');

        Route::patch('/categories/{id}/restore', [CategoryController::class, 'restore'])
            ->name('categories.restore');

        Route::resource('categories', CategoryController::class);


        // Products Management
        Route::get('/products/archived', [ProductController::class, 'archived'])
            ->name('products.archived');

        Route::patch('/products/{id}/restore', [ProductController::class, 'restore'])
            ->name('products.restore');

        Route::resource('products', ProductController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);


        // Suppliers
        Route::get('/suppliers/archived', [SupplierController::class, 'archived'])
            ->name('suppliers.archived');

        Route::patch('/suppliers/{id}/restore', [SupplierController::class, 'restore'])
            ->name('suppliers.restore');

        Route::resource('suppliers', SupplierController::class);


        // Customers
        Route::get('/customers/archived', [CustomerController::class, 'archived'])
            ->name('customers.archived');

        Route::patch('/customers/{id}/restore', [CustomerController::class, 'restore'])
            ->name('customers.restore');

        Route::resource('customers', CustomerController::class)
            ->only(['index', 'show', 'edit', 'update', 'destroy']);


        // Purchases
        Route::resource('purchases', PurchaseController::class)
            ->only(['index', 'create', 'store', 'show']);

        //Employees
        Route::get('/employees/archived', [EmployeeController::class, 'archived'])
            ->name('employees.archived');

        Route::patch('/employees/{employee}/restore', [EmployeeController::class, 'restore'])
            ->name('employees.restore');

        Route::resource('employees', EmployeeController::class)
            ->except(['show']);

    });

    // Products - Both Admin & Employee
    Route::resource('products', ProductController::class)
        ->only(['index', 'show']);

});