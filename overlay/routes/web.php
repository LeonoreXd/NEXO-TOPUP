<?php
use App\Http\Controllers\{AdminController, AuthController, CallbackController, HomeController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/game/{slug}', [HomeController::class, 'game']);
Route::post('/api/validate', [HomeController::class, 'validateId']);
Route::post('/order', [HomeController::class, 'store']);
Route::get('/invoice/{inv}', [HomeController::class, 'invoice']);
Route::match(['get', 'post'], '/cek-pesanan', [HomeController::class, 'check']);

Route::post('/callback/tripay', [CallbackController::class, 'tripay']);
Route::post('/callback/digiflazz', [CallbackController::class, 'digiflazz']);

Route::match(['get', 'post'], '/login', [AuthController::class, 'login'])->name('login');
Route::match(['get', 'post'], '/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::middleware('auth')->group(function () {
    Route::get('/member', [AuthController::class, 'dashboard']);
    Route::post('/member/deposit', [AuthController::class, 'deposit']);
    Route::post('/member/profile', [AuthController::class, 'profile']);
});

Route::prefix('admin')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', [AdminController::class, 'home']);
    Route::match(['get', 'post'], '/settings', [AdminController::class, 'settings']);
    Route::post('/games/{id}/import', [AdminController::class, 'import']);
    Route::get('/{k}', [AdminController::class, 'index']);
    Route::get('/{k}/create', [AdminController::class, 'form']);
    Route::post('/{k}', [AdminController::class, 'save']);
    Route::get('/{k}/{id}/edit', [AdminController::class, 'form']);
    Route::post('/{k}/{id}', [AdminController::class, 'save']);
    Route::delete('/{k}/{id}', [AdminController::class, 'destroy']);
});
