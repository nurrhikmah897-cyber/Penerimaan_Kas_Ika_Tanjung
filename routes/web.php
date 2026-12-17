<?php

use App\Http\Controllers\Admin\KnowledgeBaseController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kasir\PaymentController;
use App\Http\Controllers\Kasir\TransactionController;
use App\Http\Controllers\Pemilik\PemilikController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::get('/admin/transactions', [AdminTransactionController::class, 'index'])
            ->name('admin.transactions.index');
        Route::get('/admin/transactions/{transaction}', [AdminTransactionController::class, 'show'])
            ->name('admin.transactions.show');
        Route::resource('/admin/users', UserController::class)
            ->names('admin.users')
            ->except(['show']);
        Route::get('/admin/knowledge-base/fakta', [KnowledgeBaseController::class, 'facts'])
            ->name('admin.knowledge-base.facts');
        Route::get('/admin/knowledge-base/hasil-akhir', [KnowledgeBaseController::class, 'conclusions'])
            ->name('admin.knowledge-base.conclusions');
        Route::get('/admin/knowledge-base/rule', [KnowledgeBaseController::class, 'rules'])
            ->name('admin.knowledge-base.rules');
        Route::get('/admin/knowledge-base/rule/tambah', [KnowledgeBaseController::class, 'createRule'])
            ->name('admin.knowledge-base.rules.create');
        Route::post('/admin/knowledge-base/rule', [KnowledgeBaseController::class, 'storeRule'])
            ->name('admin.knowledge-base.rules.store');
        Route::get('/admin/knowledge-base/rule/{rule}/ubah', [KnowledgeBaseController::class, 'editRule'])
            ->name('admin.knowledge-base.rules.edit');
        Route::put('/admin/knowledge-base/rule/{rule}', [KnowledgeBaseController::class, 'updateRule'])
            ->name('admin.knowledge-base.rules.update');
        Route::delete('/admin/knowledge-base/rule/{rule}', [KnowledgeBaseController::class, 'destroyRule'])
            ->name('admin.knowledge-base.rules.destroy');
    });

    Route::middleware('role:kasir')->group(function () {
        Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])->name('kasir.dashboard');
        Route::resource('/kasir/transactions', TransactionController::class)->names('kasir.transactions');
        Route::post('/kasir/transactions/{transaction}/payments', [TransactionController::class, 'storePayment'])
            ->name('kasir.transactions.payments.store');
        Route::get('/kasir/payments', [PaymentController::class, 'index'])->name('kasir.payments.index');
    });

    Route::middleware('role:pemilik')->group(function () {
        Route::get('/pemilik/dashboard', [DashboardController::class, 'pemilik'])->name('pemilik.dashboard');
        Route::get('/pemilik/transactions', [PemilikController::class, 'transactions'])
            ->name('pemilik.transactions.index');
        Route::get('/pemilik/transactions/{transaction}', [PemilikController::class, 'showTransaction'])
            ->name('pemilik.transactions.show');
        Route::get('/pemilik/laporan', [PemilikController::class, 'report'])
            ->name('pemilik.report');
        Route::get('/pemilik/notifikasi-whatsapp', [PemilikController::class, 'notifications'])
            ->name('pemilik.notifications');
        Route::post('/pemilik/notifikasi-whatsapp/{notification}/kirim-ulang', [PemilikController::class, 'resendNotification'])
            ->name('pemilik.notifications.resend');
    });
});
