<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::resource('residents', ResidentController::class)->middleware('admin');
// Export residents to CSV (Excel-friendly)
Route::get('residents-export', [ResidentController::class, 'export'])->name('residents.export')->middleware('admin');
// Upload resident photo (admin only)
Route::post('residents/{resident}/photo', [ResidentController::class, 'uploadPhoto'])->name('residents.photo')->middleware('admin');
// Allow GET /visitors to redirect to the registration form to avoid 405 errors
Route::get('visitors', function () {
	return redirect()->route('visitors.create');
});
Route::resource('visitors', VisitorController::class)->only(['create','store']);

// Visitor Sign Out
use App\Http\Controllers\VisitorSignOutController;
Route::get('visitors/sign-out', [VisitorSignOutController::class, 'showSignOut'])->name('visitors.sign-out');
Route::post('visitors/sign-out', [VisitorSignOutController::class, 'signOut'])->name('visitors.sign-out.submit');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('admin');

// Terms & Policy
Route::view('terms', 'terms')->name('terms');

// Admin auth
use App\Http\Controllers\AdminAuthController;
Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
// Password / forgot routes (simple handler)
Route::get('password/forgot', [AdminAuthController::class, 'showForgot'])->name('password.request');
Route::post('password/forgot', [AdminAuthController::class, 'sendForgot'])->name('password.send');

// Admin management (create new admin) - protected by admin middleware
use App\Http\Controllers\AdminController;
Route::get('admin/create', [AdminController::class, 'create'])->name('admin.create')->middleware('admin');
Route::post('admin', [AdminController::class, 'store'])->name('admin.store')->middleware('admin');
// Admin management routes
Route::get('admin', [AdminController::class, 'index'])->name('admin.index')->middleware('admin');
Route::get('admin/{admin}/edit', [AdminController::class, 'edit'])->name('admin.edit')->middleware('admin');
Route::put('admin/{admin}', [AdminController::class, 'update'])->name('admin.update')->middleware('admin');
Route::delete('admin/{admin}', [AdminController::class, 'destroy'])->name('admin.destroy')->middleware('admin');

// Visitor notifications management (admin only)
Route::get('admin/notifications', [AdminController::class, 'notifications'])->name('admin.notifications')->middleware('admin');
Route::post('admin/notifications/{id}/resend', [AdminController::class, 'resendNotification'])->name('admin.notifications.resend')->middleware('admin');

// Reports (admin only)
use App\Http\Controllers\ReportsController;
Route::get('reports/weekly', [ReportsController::class, 'weekly'])->name('reports.weekly')->middleware('admin');
Route::get('reports/monthly', [ReportsController::class, 'monthly'])->name('reports.monthly')->middleware('admin');

// (debug route removed)

