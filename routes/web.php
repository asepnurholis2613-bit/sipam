<?php

use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Masyarakat\AspirationController as MasyarakatAspirationController;
use App\Http\Controllers\Masyarakat\ComplaintController as MasyarakatComplaintController;
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Petugas\ComplaintController as PetugasComplaintController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SIPAM
|--------------------------------------------------------------------------
*/

// Halaman Publik
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/tracking', [LandingController::class, 'tracking'])->name('tracking');

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Profil Pengguna (Semua Role)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Area Role Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pengelolaan Pengaduan
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaint}/verify', [AdminComplaintController::class, 'verify'])->name('complaints.verify');
    Route::post('/complaints/{complaint}/reject', [AdminComplaintController::class, 'reject'])->name('complaints.reject');
    Route::post('/complaints/{complaint}/request-info', [AdminComplaintController::class, 'requestInfo'])->name('complaints.request-info');
    Route::delete('/complaints/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');

    // Pengelolaan Pengguna
    Route::resource('users', AdminUserController::class);

    // Pengelolaan Kategori
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Pengelolaan Instansi (Departments)
    Route::get('/departments', [AdminDepartmentController::class, 'index'])->name('departments.index');
    Route::post('/departments', [AdminDepartmentController::class, 'store'])->name('departments.store');
    Route::put('/departments/{department}', [AdminDepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [AdminDepartmentController::class, 'destroy'])->name('departments.destroy');

    // Pengelolaan Aspirasi
    Route::get('/aspirations', [AdminAspirationController::class, 'index'])->name('aspirations.index');
    Route::get('/aspirations/{aspiration}', [AdminAspirationController::class, 'show'])->name('aspirations.show');
    Route::post('/aspirations/{aspiration}/respond', [AdminAspirationController::class, 'respond'])->name('aspirations.respond');
    Route::delete('/aspirations/{aspiration}', [AdminAspirationController::class, 'destroy'])->name('aspirations.destroy');

    // Laporan & Rekapitulasi
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

// Area Role Petugas
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    Route::get('/complaints', [PetugasComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [PetugasComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaint}/status', [PetugasComplaintController::class, 'updateStatus'])->name('complaints.update-status');
    Route::post('/complaints/{complaint}/response', [PetugasComplaintController::class, 'addResponse'])->name('complaints.add-response');
});

// Area Role Masyarakat
Route::middleware(['auth', 'role:masyarakat'])->prefix('masyarakat')->name('masyarakat.')->group(function () {
    Route::get('/dashboard', [MasyarakatDashboardController::class, 'index'])->name('dashboard');

    // Pengaduan Saya
    Route::get('/complaints', [MasyarakatComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [MasyarakatComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [MasyarakatComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{complaint}', [MasyarakatComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaint}/response', [MasyarakatComplaintController::class, 'addResponse'])->name('complaints.add-response');

    // Aspirasi Saya
    Route::get('/aspirations', [MasyarakatAspirationController::class, 'index'])->name('aspirations.index');
    Route::get('/aspirations/create', [MasyarakatAspirationController::class, 'create'])->name('aspirations.create');
    Route::post('/aspirations', [MasyarakatAspirationController::class, 'store'])->name('aspirations.store');
    Route::get('/aspirations/{aspiration}', [MasyarakatAspirationController::class, 'show'])->name('aspirations.show');
});
