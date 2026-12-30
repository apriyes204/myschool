<?php
// Route::get('/', function () {
//     return view('welcome');
// });

// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\PresensiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::redirect('/', '/portal');
// Route::redirect('/login', '/portal/login')->name('login');

// Route::get('/', function () {
//     return redirect(auth()->user()?->isAdmin() ? '/admin' : '/portal');
// });

// Route::redirect('/login', '/portal/login')->name('login');

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect('/portal/login'); // Halaman login utama untuk semua user
    }

    $user = Auth::user();

    if ($user->hasRole('super_admin')) {
        return redirect('/admin');
    }

    if ($user->hasAnyRole(['teacher', 'student'])) {
        return redirect('/portal');
    }

    return abort(403);
});

// Route::middleware('guest')->group(function () {
//     Route::get('/login', [AuthController::class, 'create'])->name('login');
//     Route::post('/login', [AuthController::class, 'store'])->name('login.store');
// });

// Route::middleware('auth')->group(function () {
//     Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

//     Route::middleware('role:student|teacher')->prefix('app')->name('app.')->group(function () {
//         Route::get('/', [PresensiController::class, 'home'])->name('home');
//         Route::post('/clock-in', [PresensiController::class, 'clockIn'])->name('clock-in');
//         Route::post('/clock-out', [PresensiController::class, 'clockOut'])->name('clock-out');
//     });
// });