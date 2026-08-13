<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Citizen\RescueReportController;
use App\Http\Controllers\Gaushala\CowController;
use App\Http\Controllers\Vet\AssignedCowController;
use App\Http\Controllers\Vet\MedicalRecordController;
use App\Http\Controllers\Volunteer\RescueTaskController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GaushalaController;
use App\Http\Controllers\Admin\RescueVerifyController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Citizen\DashboardController as CitizenDashboard;
use App\Http\Controllers\Gaushala\DashboardController as GaushalaDashboard;
use App\Http\Controllers\Vet\DashboardController as VetDashboard;
use App\Http\Controllers\Volunteer\DashboardController as VolunteerDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Gaushala\RescueRequestController as GaushalaRescueController;


// ------- Public Routes -------
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ------- Login ke baad ye decide karega kaunse dashboard pe bhejna hai -------
Route::middleware('auth')->get('/dashboard', DashboardRedirectController::class)->name('dashboard');

// ------- Citizen Routes -------
Route::middleware(['auth', 'role:citizen'])->prefix('citizen')->name('citizen.')->group(function () {
    Route::get('/dashboard', [CitizenDashboard::class, 'index'])->name('dashboard');

    // Rescue Report Routes
    Route::get('/rescue-report/create', [RescueReportController::class, 'create'])->name('rescue.create');
    Route::post('/rescue-report', [RescueReportController::class, 'store'])->name('rescue.store');
    Route::get('/rescue-report/my-reports', [RescueReportController::class, 'myReports'])->name('rescue.my-reports');
});

// ------- Gaushala Routes -------
Route::middleware(['auth', 'role:gaushala'])->prefix('gaushala')->name('gaushala.')->group(function () {
    Route::get('/dashboard', [GaushalaDashboard::class, 'index'])->name('dashboard');

    Route::get('/rescue-requests', [GaushalaRescueController::class, 'index'])->name('rescue.index');
    Route::get('/rescue-requests/{rescueRequest}', [GaushalaRescueController::class, 'show'])->name('rescue.show');
    Route::patch('/rescue-requests/{rescueRequest}/accept', [GaushalaRescueController::class, 'accept'])->name('rescue.accept');
    Route::patch('/rescue-requests/{rescueRequest}/reject', [GaushalaRescueController::class, 'reject'])->name('rescue.reject');
    Route::patch('/rescue-requests/{rescueRequest}/status', [GaushalaRescueController::class, 'updateStatus'])->name('rescue.status');

    Route::resource('cows', CowController::class);
});

// ------- Vet Routes -------
Route::middleware(['auth', 'role:vet'])->prefix('vet')->name('vet.')->group(function () {
    Route::get('/dashboard', [VetDashboard::class, 'index'])->name('dashboard');

    Route::get('/assigned-cows', [AssignedCowController::class, 'index'])->name('assigned-cows');
    Route::get('/cows/{cow}/records', [MedicalRecordController::class, 'index'])->name('records.index');
    Route::post('/cows/{cow}/records', [MedicalRecordController::class, 'store'])->name('records.store');
});

// ------- Volunteer Routes -------
Route::middleware(['auth', 'role:volunteer'])->prefix('volunteer')->name('volunteer.')->group(function () {
    Route::get('/dashboard', [VolunteerDashboard::class, 'index'])->name('dashboard');

    Route::get('/rescue-tasks', [RescueTaskController::class, 'index'])->name('tasks.index');
    Route::patch('/rescue-tasks/{rescueRequest}/accept', [RescueTaskController::class, 'accept'])->name('tasks.accept');
    Route::patch('/rescue-tasks/{rescueRequest}/in-progress', [RescueTaskController::class, 'markInProgress'])->name('tasks.in-progress');
    Route::patch('/rescue-tasks/{rescueRequest}/complete', [RescueTaskController::class, 'markCompleted'])->name('tasks.complete');
});

// ------- Admin Routes -------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/gaushalas', [GaushalaController::class, 'index'])->name('gaushalas.index');
    Route::patch('/gaushalas/{gaushala}/toggle-verify', [GaushalaController::class, 'toggleVerify'])->name('gaushalas.toggle-verify');
    Route::delete('/gaushalas/{gaushala}', [GaushalaController::class, 'destroy'])->name('gaushalas.destroy');

    Route::get('/rescue-verify', [RescueVerifyController::class, 'index'])->name('rescue-verify.index');
    Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
});

// ------- Profile Routes (Breeze default) -------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';