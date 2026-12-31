<?php

use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Models\Room;
use Illuminate\Support\Facades\Route;

// Halaman Depan Publik (Katalog Kamar Kosong)
Route::get('/', function () {
    $rooms = Room::with('images')->where('status', 'kosong')->orderBy('room_number')->get();
    return view('welcome', compact('rooms'));
})->name('home');

// Route Profile (Bisa diakses Admin maupun Client yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Khusus Admin Kos
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('rooms', RoomController::class);
    Route::resource('tenants', TenantController::class);
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/generate', [PaymentController::class, 'generate'])->name('payments.generate');
    Route::patch('/payments/{payment}/pay', [PaymentController::class, 'markAsPaid'])->name('payments.pay');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/settings', [SettingController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    Route::delete('/room-images/{image}', [RoomController::class, 'deleteImage'])->name('admin.rooms.images.destroy');
});

// Route Khusus Client (Penghuni / Calon Penyewa)
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', function () {
        $rooms = Room::with('images')->where('status', 'kosong')->orderBy('room_number')->get();
        return view('client.dashboard', compact('rooms'));
    })->name('dashboard');
});

require __DIR__.'/auth.php';