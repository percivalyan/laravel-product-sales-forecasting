<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\KodeKriteriaController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Prinsip Best Practice:
| - Gunakan single responsibility per route
| - Middleware dipanggil dengan aman tanpa logika berlebih
| - Hindari logika kompleks di closure route
| - Gunakan dependency injection & route naming konsisten
|--------------------------------------------------------------------------
*/

// Default route: redirect sesuai status login
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// =====================
// 🔐 AUTHENTICATION
// =====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================
// 🏠 DASHBOARD (ALL ROLES)
// =====================
Route::get('/dashboard', function (Request $request) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(DashboardController::class)->index($req)
    );
})->name('dashboard');

// =====================
// 👥 USER MANAGEMENT (ADMIN ONLY)
// =====================
Route::get('/users', function (Request $request) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(UserManagementController::class)->index($req),
        'admin'
    );
})->name('users.index');

Route::get('/users/create', function (Request $request) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(UserManagementController::class)->create($req),
        'admin'
    );
})->name('users.create');

Route::post('/users', function (Request $request) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(UserManagementController::class)->store($req),
        'admin'
    );
})->name('users.store');

Route::get('/users/{id}/edit', function (Request $request, $id) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(UserManagementController::class)->edit($id),
        'admin'
    );
})->name('users.edit');

Route::put('/users/{id}', function (Request $request, $id) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(UserManagementController::class)->update($req, $id),
        'admin'
    );
})->name('users.update');

Route::delete('/users/{id}', function (Request $request, $id) {
    return (new AuthMiddleware)->handle(
        $request,
        fn($req) => app(UserManagementController::class)->destroy($id),
        'admin'
    );
})->name('users.destroy');

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PrediksiController;

Route::middleware(['auth'])->group(function () {

    Route::resource('produk', ProdukController::class)->except(['show']);

    Route::resource('penjualan', PenjualanController::class);

    Route::post(
        'penjualan/{penjualan}/import',
        [PenjualanController::class, 'import']
    )->name('penjualan.import');

    Route::delete(
        'penjualan/{penjualan}/cancel-import',
        [PenjualanController::class, 'cancelImport']
    )->name('penjualan.cancelImport');

    Route::get(
        'dataset',
        [PenjualanController::class, 'dataset']
    )->name('penjualan.dataset');

Route::get('prediksi', [PrediksiController::class, 'index'])
    ->name('penjualan.prediksi');

Route::post('prediksi', [PrediksiController::class, 'predict'])
    ->name('penjualan.prediksi.run');

Route::get('prediksi/{id}', [PrediksiController::class, 'show'])
    ->name('penjualan.prediksi.show');


});
