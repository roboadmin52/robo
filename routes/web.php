<?php

use App\Http\Controllers\ProfileController;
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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/checkout/{plan}', [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscriptions.checkout');
    Route::get('/subscriptions/success', [\App\Http\Controllers\SubscriptionController::class, 'success'])->name('subscriptions.success');
    Route::post('/subscriptions/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('/subscriptions/resume', [\App\Http\Controllers\SubscriptionController::class, 'resume'])->name('subscriptions.resume');

    Route::resource('requests', \App\Http\Controllers\ServiceRequestController::class);
    Route::resource('addresses', \App\Http\Controllers\UserAddressController::class);
    Route::get('requests/{serviceRequest}/chat', [\App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::post('requests/{serviceRequest}/chat', [\App\Http\Controllers\ChatController::class, 'store'])->name('chat.store');
});

Route::middleware(['auth', 'role:Staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Staff\DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports/requests/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportRequests'])->name('reports.requests.export');
    Route::get('/reports/revenue/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportRevenue'])->name('reports.revenue.export');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
    Route::get('subscriptions', [\App\Http\Controllers\Admin\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('subscriptions/{id}/cancel', [\App\Http\Controllers\Admin\SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::resource('categories', \App\Http\Controllers\Admin\ServiceCategoryController::class);
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('templates', \App\Http\Controllers\Admin\FormTemplateController::class);
    Route::resource('requests', \App\Http\Controllers\Admin\ServiceRequestController::class)->only(['index', 'show']);
    Route::post('requests/{serviceRequest}/status', [\App\Http\Controllers\Admin\ServiceRequestController::class, 'updateStatus'])->name('requests.status');
});
