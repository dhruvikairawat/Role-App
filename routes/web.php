<?php
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? view('admin.dashboard')
            : view('user.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/* ADMIN ROUTES */
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
