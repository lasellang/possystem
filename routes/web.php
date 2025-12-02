<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\AccountController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication Routes (Kita akan buat view login di tahap selanjutnya)
Route::get('/', function () { return redirect()->route('login'); });
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/products/scan-receipt', [App\Http\Controllers\ProductController::class, 'scanReceipt'])->name('products.scan');
Route::post('/products/import', [App\Http\Controllers\ProductController::class, 'importBatch'])->name('products.import');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS (Point of Sale)
    Route::get('/pos', [TransactionController::class, 'pos'])->name('pos.index');
    Route::post('/pos/store', [TransactionController::class, 'store'])->name('pos.store');
    
    // Products & Categories
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    
    // Transactions History
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
    
    // Finance
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('/finance/store', [FinanceController::class, 'store'])->name('finance.store');
    Route::resource('accounts', AccountController::class);
    
    // Debts
    Route::resource('debts', DebtController::class);
    Route::post('/debts/{debt}/pay', [DebtController::class, 'payment'])->name('debts.pay');
    
    // Reports
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    
    // AI Analysis (Placeholder route for upcoming feature)
    Route::get('/analysis', [App\Http\Controllers\AnalysisController::class, 'index'])->name('analysis.index');
Route::post('/analysis/generate', [App\Http\Controllers\AnalysisController::class, 'generate'])->name('analysis.generate');
Route::post('/analysis/chat', [App\Http\Controllers\AnalysisController::class, 'chat'])->name('analysis.chat');
});

// Setup Auth Controller Sederhana untuk sementara (bisa dipindah ke file terpisah)
// Agar route di atas tidak error saat di-cache, pastikan Controller Auth ada.
// Jika Anda menggunakan Breeze/UI, route ini menyesuaikan. 
// Untuk tutorial ini, kita asumsikan pakai default Laravel UI atau manual.