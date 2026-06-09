<?php

use App\Http\Controllers\BillController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public landing page
Route::get('/', function () {
    return view('welcome');
});

// Bill lookup (public)
Route::get('lookup', [CustomerPortalController::class, 'lookup'])->name('portal.lookup');

// Customer Portal (authenticated customers)
Route::middleware(['auth'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/bills', [CustomerPortalController::class, 'bills'])->name('bills');
    Route::patch('/bills/{bill}/pay', [CustomerPortalController::class, 'payBill'])->name('bills.pay');
    Route::get('/profile', [CustomerPortalController::class, 'profile'])->name('profile');
});

// Admin Dashboard (authenticated)
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = auth()->user();
    
    // Redirect customers to their portal
    if ($user && $user->isCustomer()) {
        return redirect()->route('portal.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customers (admin only)
    Route::resource('customers', CustomerController::class);

    // Meters (admin only)
    Route::resource('meters', MeterController::class);

    // Bills (admin only)
    Route::resource('bills', BillController::class)->except(['create']);
    Route::get('bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::patch('bills/{bill}/mark-paid', [BillController::class, 'markPaid'])->name('bills.mark-paid');
    Route::get('report', [BillController::class, 'report'])->name('bills.report');
});

require __DIR__.'/auth.php';
