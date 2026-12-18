<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;

Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/menu', [CustomerController::class, 'menu'])->name('menu');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/reservasi', [CustomerController::class, 'reservation'])->name('reservation');
    Route::post('/reservasi', [CustomerController::class, 'storeReservation'])->name('reservation.store');
    
    Route::get('/denah-meja', [CustomerController::class, 'tableLayout'])->name('table.layout');
    
    Route::post('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
    
    Route::get('/riwayat', [CustomerController::class, 'history'])->name('history');

    Route::get('/pembayaran/{order}', [CustomerController::class, 'payment'])->name('payment.show');
    Route::post('/pembayaran/{order}/bukti', [CustomerController::class, 'uploadPaymentProof'])->name('payment.proof.upload');
});

Route::get('/bukti-bayar/{order}', [\App\Http\Controllers\PaymentProofController::class, 'show'])
    ->middleware('auth')->name('payment.proof.show');

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', function () { return redirect()->route('owner.menu.index'); })->name('dashboard');

    Route::get('/menu', [\App\Http\Controllers\OwnerController::class, 'menuIndex'])->name('menu.index');
    Route::post('/menu', [\App\Http\Controllers\OwnerController::class, 'menuStore'])->name('menu.store');
    Route::put('/menu/{id}', [\App\Http\Controllers\OwnerController::class, 'menuUpdate'])->name('menu.update');
    Route::patch('/menu/{id}/toggle', [\App\Http\Controllers\OwnerController::class, 'menuToggle'])->name('menu.toggle');
    Route::patch('/menu/{id}/popular', [\App\Http\Controllers\OwnerController::class, 'menuTogglePopular'])->name('menu.popular');
    Route::delete('/menu/{id}', [\App\Http\Controllers\OwnerController::class, 'menuDestroy'])->name('menu.destroy');
    
    Route::post('/category', [\App\Http\Controllers\OwnerController::class, 'categoryStore'])->name('category.store');
    Route::put('/category/{id}', [\App\Http\Controllers\OwnerController::class, 'categoryUpdate'])->name('category.update');
    Route::delete('/category/{id}', [\App\Http\Controllers\OwnerController::class, 'categoryDestroy'])->name('category.destroy');

    Route::get('/laporan-pemesanan', [\App\Http\Controllers\OwnerController::class, 'reportOrders'])->name('reports.orders');
    Route::get('/laporan-reservasi', [\App\Http\Controllers\OwnerController::class, 'reportReservations'])->name('reports.reservations');

    Route::get('/pengaturan-pembayaran', [\App\Http\Controllers\PaymentSettingController::class, 'edit'])->name('payment-settings.edit');
    Route::put('/pengaturan-pembayaran', [\App\Http\Controllers\PaymentSettingController::class, 'update'])->name('payment-settings.update');

    Route::get('/laporan-pemesanan/export/{format}', [\App\Http\Controllers\OwnerController::class, 'exportOrders'])
        ->whereIn('format', ['pdf', 'excel'])->name('reports.orders.export');
    Route::get('/laporan-reservasi/export/{format}', [\App\Http\Controllers\OwnerController::class, 'exportReservations'])
        ->whereIn('format', ['pdf', 'excel'])->name('reports.reservations.export');
});

Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', function () { return redirect()->route('cashier.orders'); })->name('dashboard');

    Route::get('/pesanan', [\App\Http\Controllers\CashierController::class, 'orders'])->name('orders');
    Route::post('/pesanan/{id}/pay', [\App\Http\Controllers\CashierController::class, 'confirmPayment'])->name('orders.pay');
    Route::post('/pesanan/{id}/unpay', [\App\Http\Controllers\CashierController::class, 'cancelPayment'])->name('orders.unpay');
    Route::post('/pesanan/{id}/tolak-bukti', [\App\Http\Controllers\CashierController::class, 'rejectPaymentProof'])->name('orders.rejectProof');
    Route::post('/pesanan/{id}/status', [\App\Http\Controllers\CashierController::class, 'updateOrderStatus'])->name('orders.updateStatus');
    
    Route::get('/reservasi', [\App\Http\Controllers\CashierController::class, 'reservations'])->name('reservations');
    Route::post('/reservasi/{id}/status', [\App\Http\Controllers\CashierController::class, 'updateReservationStatus'])->name('reservations.updateStatus');

    Route::get('/menu', [\App\Http\Controllers\CashierController::class, 'menus'])->name('menus');
    Route::post('/menu/{id}/sold-out', [\App\Http\Controllers\CashierController::class, 'toggleSoldOut'])->name('menus.soldOut');
});

require __DIR__.'/auth.php';