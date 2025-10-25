<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AttendanceController;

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

    Route::prefix('attendance')->group(function () {
        // Dashboard Widget AJAX calls
        Route::get('/status', [AttendanceController::class, 'getStatus'])->name('attendance.status');
        Route::post('/clockin', [AttendanceController::class, 'ajaxClockIn'])->name('attendance.clockin');
        Route::post('/startbreak', [AttendanceController::class, 'ajaxStartBreak'])->name('attendance.startbreak');
        Route::post('/endbreak', [AttendanceController::class, 'ajaxEndBreak'])->name('attendance.endbreak');
        Route::post('/clockout', [AttendanceController::class, 'ajaxClockOut'])->name('attendance.clockout');

        // Future: Dedicated attendance history page
        Route::get('/history', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/history/data', [AttendanceController::class, 'getData'])->name('attendance.data');
    });

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/data', [ClientController::class, 'getClients'])->name('clients.data');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    
    // Payment routes
    Route::get('/clients/{client}/payments', [ClientController::class, 'getPayments'])->name('clients.payments.index');
    Route::post('/clients/{client}/payments', [ClientController::class, 'storePayment'])->name('clients.payments.store');
    // Add routes for viewing/editing/deleting payments if needed
});