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
use App\Http\Controllers\OvertimeRequestController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', function () {
    return auth()->check() 
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

// Authentication Routes
Auth::routes([
    'register' => false,    // Disable public registration
    'reset' => false,       // Disable password reset
    'verify' => false,      // Disable email verification
]);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Session Management
    Route::post('/sidebar/toggle', function (Request $request) {
        session(['sidebar_collapsed' => $request->boolean('collapsed')]);
        return response()->json(['success' => true]);
    })->name('sidebar.toggle');

    // Dashboard Routes
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/stats', [DashboardController::class, 'getStats'])->name('stats');
        Route::get('/activity', [DashboardController::class, 'getActivityFeed'])->name('activity');
        Route::get('/weekly-summary', [DashboardController::class, 'getWeeklySummary'])->name('weekly-summary');
    });
    // Redirect /home to /dashboard for backward compatibility
    Route::redirect('/home', '/dashboard')->name('home.redirect');

    // User Management Routes
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/data', [UserController::class, 'getUsers'])->name('data');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
    });
    Route::get('/users/earnings-summary', [UserController::class, 'getEarningsSummary'])->name('users.earnings-summary');
Route::get('/salary/periods/active', [UserController::class, 'getActiveSalaryPeriods'])->name('salary.periods.active');
Route::get('/users/{user}/worked-hours/{periodId}', [UserController::class, 'getWorkedHours'])->name('users.worked-hours');
Route::post('/users/{user}/process-salary', [UserController::class, 'processSalary'])->name('users.process-salary');

    // Product Management Routes
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/data', [ProductController::class, 'getProducts'])->name('data');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        
        // Import/Export Routes - FIXED
        Route::prefix('import-export')->name('import-export.')->group(function () {
            Route::post('/import', [ProductController::class, 'import'])->name('import');
            Route::get('/export', [ProductController::class, 'export'])->name('export');
            Route::get('/download-template', [ProductController::class, 'downloadTemplate'])->name('download.template');
            Route::get('/download-error-report/{fileName}', [ProductController::class, 'downloadErrorReport'])->name('download.error.report');
        });

        // Add direct alias for the error report route
        Route::get('/download-error-report/{fileName}', [ProductController::class, 'downloadErrorReport'])->name('download.error.report.direct');
    });

    // Role & Permission Management Routes
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/data', [RoleController::class, 'getRoles'])->name('data');
        Route::get('/create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        Route::get('/{role}', [RoleController::class, 'show'])->name('show');
        
        // Permission Management
        Route::get('/{role}/permissions', [RoleController::class, 'showPermissions'])->name('permissions.show');
        Route::put('/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('permissions.update');
    });

    // Sales Management Routes
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::get('/data', [SaleController::class, 'getSales'])->name('data');
        Route::get('/create', [SaleController::class, 'create'])->name('create');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('/{sale}/edit', [SaleController::class, 'edit'])->name('edit');
        Route::put('/{sale}', [SaleController::class, 'update'])->name('update');
        Route::delete('/{sale}', [SaleController::class, 'destroy'])->name('destroy');
        Route::get('/{sale}', [SaleController::class, 'show'])->name('show');
        Route::get('/{sale}/invoice', [SaleController::class, 'showInvoice'])->name('invoice');
    });

    // Client Management Routes
    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/data', [ClientController::class, 'getClients'])->name('data');
        Route::get('/create', [ClientController::class, 'create'])->name('create');
        Route::post('/', [ClientController::class, 'store'])->name('store');
        Route::get('/{client}', [ClientController::class, 'show'])->name('show');
        Route::get('/{client}/edit', [ClientController::class, 'edit'])->name('edit');
        Route::put('/{client}', [ClientController::class, 'update'])->name('update');
        Route::delete('/{client}', [ClientController::class, 'destroy'])->name('destroy');
        
        // Payment Management
        Route::prefix('{client}/payments')->name('payments.')->group(function () {
            Route::get('/', [ClientController::class, 'getPayments'])->name('index');
            Route::post('/', [ClientController::class, 'storePayment'])->name('store');
        });
    });

    // Attendance Management Routes
    Route::prefix('attendance')->name('attendance.')->group(function () {
        // Real-time Widget Actions
        // Attendance Routes
        
            Route::prefix('widget')->name('widget.')->group(function () {
                Route::get('/status', [AttendanceController::class, 'getStatus'])->name('status');
                Route::post('/clockin', [AttendanceController::class, 'ajaxClockIn'])->name('clockin');
                Route::post('/startbreak', [AttendanceController::class, 'ajaxStartBreak'])->name('startbreak');
                Route::post('/endbreak', [AttendanceController::class, 'ajaxEndBreak'])->name('endbreak');
                Route::post('/clockout', [AttendanceController::class, 'ajaxClockOut'])->name('clockout');
                Route::post('/moretime', [AttendanceController::class, 'requestMoreTime'])->name('requestMoreTime');
            });
            Route::get('/history', [AttendanceController::class, 'index'])->name('index');
        

        Route::get('/status', [AttendanceController::class, 'getStatus'])->name('status');
            Route::post('/clockin', [AttendanceController::class, 'ajaxClockIn'])->name('clockin');
            Route::post('/startbreak', [AttendanceController::class, 'ajaxStartBreak'])->name('startbreak');
            Route::post('/endbreak', [AttendanceController::class, 'ajaxEndBreak'])->name('endbreak');
            Route::post('/clockout', [AttendanceController::class, 'ajaxClockOut'])->name('clockout');
            Route::post('/moretime', [AttendanceController::class, 'requestMoreTime'])->name('requestMoreTime');

        // Attendance History & Management
        Route::get('/history', [AttendanceController::class, 'index'])->name('index');
        Route::get('/history/data', [AttendanceController::class, 'getData'])->name('data');
    });

    Route::get('/attendance/data', [AttendanceController::class, 'getAttendanceData'])->name('attendance.data');
Route::get('/attendance/stats', [AttendanceController::class, 'getStats'])->name('attendance.stats');
Route::get('/attendance/{id}/details', [AttendanceController::class, 'getRecordDetails'])->name('attendance.details');

    // Overtime Request Routes
    Route::get('/overtime-requests', [OvertimeRequestController::class, 'index'])->name('overtime.requests.index');
    Route::get('/overtime-requests/data', [OvertimeRequestController::class, 'getData'])->name('overtime.requests.data');
    Route::post('/overtime-requests/{overtimeRequest}/approve', [OvertimeRequestController::class, 'approve'])->name('overtime.requests.approve');
    Route::post('/overtime-requests/{overtimeRequest}/deny', [OvertimeRequestController::class, 'deny'])->name('overtime.requests.deny');
    Route::post('/overtime-requests', [OvertimeRequestController::class, 'store'])->name('overtime.requests.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/tracked-time', [DashboardController::class, 'getTrackedTime'])->name('dashboard.tracked-time');
Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
Route::get('/dashboard/activity-feed', [DashboardController::class, 'getActivityFeed'])->name('dashboard.activity-feed');
Route::get('/dashboard/weekly-summary', [DashboardController::class, 'getWeeklySummary'])->name('dashboard.weekly-summary');
Route::get('/dashboard/live-stats', [DashboardController::class, 'getLiveStats'])->name('dashboard.live-stats');
});

// Fallback Route for 404 pages
Route::fallback(function () {
    if (auth()->check()) {
        return redirect()->route('dashboard.index');
    }
    return redirect()->route('home');
});