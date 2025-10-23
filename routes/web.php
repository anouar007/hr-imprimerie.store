<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;

// Public landing page (optional)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Sidebar toggle (AJAX)
Route::post('/sidebar/toggle', function (Request $request) {
    session(['sidebar_collapsed' => $request->boolean('collapsed')]);
    return response()->json(['success' => true]);
})->name('sidebar.toggle')->middleware('auth');

// Authentication routes (login, register, etc.)
Auth::routes([
    'register' => false, // disable public registration (common in internal apps)
    'reset' => false,
    'verify' => false,
]);

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    
    // Main dashboard (default after login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User management
    
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/data', [UserController::class, 'getUsers'])->name('users.data');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');


    // Product management
    
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/data', [ProductController::class, 'getProducts'])->name('products.data');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        // Import routes
        Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
        Route::get('/products/import/download-template', [ProductController::class, 'downloadTemplate'])->name('products.download.template');
        Route::get('/products/import/download-error-report/{fileName}', [ProductController::class, 'downloadErrorReport'])->name('products.download.error.report');
        Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');

        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/data', [RoleController::class, 'getRoles'])->name('roles.data');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        // Routes for managing permissions of a specific role
        Route::get('/roles/{role}/permissions', [RoleController::class, 'showPermissions'])->name('roles.permissions.show');
        Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');


    // Sales management
    
        Route::resource('sales', SaleController::class)->except(['show']);

    // Optional: Redirect /home to /dashboard for backward compatibility
    Route::redirect('/home', '/dashboard');
});