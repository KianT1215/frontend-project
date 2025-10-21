<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClientController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login-options', 'auth.login-options');
Route::view('/login/admin', 'auth.admin-login');
Route::view('/login/lawyer', 'auth.lawyer-login');
Route::view('/login/client', 'auth.client-login');

Route::view('/register', 'auth.register');
Route::view('/register/lawyer', 'auth.register-lawyer');
Route::view('/register/client', 'auth.register-client');

Route::get('/user/dashboard', [ClientController::class, 'dashboard'])->name('user.dashboard');
Route::get('/user/cases', [ClientController::class, 'cases'])->name('user.cases');
Route::get('/user/cases/{id}', [ClientController::class, 'viewCase'])->name('user.case.view');
Route::get('/user/documents', [ClientController::class, 'documents'])->name('user.documents');
Route::get('/user/profile', [ClientController::class, 'profile'])->name('user.profile');

Route::get('/test-dashboard', function () {
    return view('user.dashboard', [
        'totalLawyers' => 2,
        'totalCases' => 0,
        'totalDocuments' => 0,
    ]);
});

Route::get('/test-lawyer-dashboard', function () {
    return view('lawyer.dashboard', [
        'totalLawyers' => 2,
        'totalCases' => 0,
        'totalDocuments' => 0,
    ]);
});

Route::get('/test-admin', function () {
    return view('admin.dashboard', [
        'totalLawyers' => 2,
        'totalCases' => 0,
        'totalDocuments' => 0,
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login-options');
})->name('logout');
