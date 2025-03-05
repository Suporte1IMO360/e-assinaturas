<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\ContractsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SignerController;
use App\Http\Controllers\TemplatesController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sign/{token}', [SignerController::class, 'show'])->name('signers.show');
Route::post('/sign/{token}', [SignerController::class, 'sign'])->name('signers.sign');
Route::post('/sign/{token}/reject', [SignerController::class, 'reject'])->name('signers.reject');
Route::get('/thankyou', [SignerController::class, 'thankyou'])->name('signers.thankyou');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/utilizadores', [UserController::class, 'index'])->name('users.index');
    // Outras rotas de admin
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('templates', TemplatesController::class);
    Route::resource('contracts', ContractsController::class);
    Route::get('/contracts/{id}/download-pdf', [ContractsController::class, 'downloadPdf'])->name('contracts.downloadPdf');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/add-funds', [BillingController::class, 'addFunds'])->name('billing.addFunds');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
