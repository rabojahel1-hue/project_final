<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\DoctorController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\UserController;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
// ------------------------------------------------------------------------------------------------------------------------
Route::get('/', function () {
    return view('welcome');
});
// -----------------------------------------------------------------------------------------------------------------------
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('/', function () {
        $usersCount    = User::count();
        $doctorsCount  = Doctor::count();
        $servicesCount = Service::count();
        return view('dashboard.index', compact('usersCount', 'doctorsCount', 'servicesCount'));
    })->name('dashboard');
// -----------------------------------------------------------------------------------------------------------------------
    Route::get('users/trash', [UserController::class, 'trash'])->name('users.trash');
    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::delete('users/force-delete-all', [UserController::class, 'forceDeleteAll'])->name('users.forceDeleteAll');
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::post('users/restore-all', [UserController::class, 'restoreAll'])->name('users.restoreAll');
// ----------------------------------------------------------------------------------------------------------------
    Route::get('services/trash', [ServiceController::class, 'trash'])->name('services.trash');
    Route::post('services/{id}/restore', [ServiceController::class, 'restore'])->name('services.restore');
    Route::delete('services/{id}/force-delete', [ServiceController::class, 'forceDelete'])->name('services.forceDelete');
    Route::post('services/restore-all', [ServiceController::class, 'restoreAll'])->name('services.restoreAll');
    Route::delete('services/force-delete-all', [ServiceController::class, 'forceDeleteAll'])->name('services.forceDeleteAll');
// -------------------------------------------------------------------------------------------------------------------
    Route::get('doctors/trash', [DoctorController::class, 'trash'])->name('doctors.trash');
    Route::post('doctors/{id}/restore', [DoctorController::class, 'restore'])->name('doctors.restore');
    Route::delete('doctors/{id}/force-delete', [DoctorController::class, 'forceDelete'])->name('doctors.forceDelete');
    Route::post('doctors/restore-all', [DoctorController::class, 'restoreAll'])->name('doctors.restoreAll');
    Route::delete('doctors/force-delete-all', [DoctorController::class, 'forceDeleteAll'])->name('doctors.forceDeleteAll');
// -------------------------------------------------------------------------------------------------------------------
    Route::resource('users', UserController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('services', ServiceController::class);
});
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');
