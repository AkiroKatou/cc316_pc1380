<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/appointments');
        }
        return back()->withErrors(['email' => 'Invalid credentials']);
    });

    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', function (Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        Auth::login($user);
        return redirect('/appointments');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::resource('appointments', AppointmentController::class);

    // View Doctors (everyone)
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');

    // Admin Only (email = admin@medcare.com)
    Route::middleware('admin')->group(function () {
        Route::resource('doctors', DoctorController::class)->except(['index']);
    });
});

// Simple Admin Middleware (no extra file needed)
Route::middleware('admin')->get('/admin', fn() => 'Welcome Admin');
Route::bind('admin', function () {
    return function ($value, $route) {
        if (auth()->user()?->email !== 'admin@medcare.com') {
            abort(403, 'Admin Access Only');
        }
        return $value;
    };
});