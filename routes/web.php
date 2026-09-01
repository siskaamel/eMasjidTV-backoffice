<?php

use App\Models\Device;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\KelolaTvController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\MasjidController;
use App\Http\Controllers\SuperAdmin\DeviceController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\MonitoringController;
use App\Http\Controllers\SuperAdmin\SettingsController;

Route::get('/', function () {
    return redirect('/login-admin');
});

// Halaman Login (tamu saja - jika sudah login, lempar ke dashboard)
Route::middleware('guest')->group(function () {
    Route::get('/login-admin', [LoginController::class, 'showLoginForm'])->name('login.admin');
    Route::post('/login-admin', [LoginController::class, 'login'])->name('login');
});

// Halaman Reset Password 
Route::middleware('guest')->group(function(){

    Route::get('/forgot-password', 
        [ForgotPasswordController::class, 'showForm']
    )->name('password.request');


    Route::post('/forgot-password', 
        [ForgotPasswordController::class, 'sendResetLink']
    )->name('password.email');


    Route::get('/reset-password/{token}', 
        [ResetPasswordController::class, 'showForm']
    )->name('password.reset');


    Route::post('/reset-password', 
        [ResetPasswordController::class, 'reset']
    )->name('password.update');

});

// Logout (harus login dulu)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Admin (harus login)
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('dashboard');


        // Pengaturan Masjid
        Route::get(
            '/settings',
            [SettingController::class, 'index']
        )->name('settings.index');


        Route::put(
            '/settings',
            [SettingController::class, 'update']
        )->name('settings.update');

        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/create', [PengumumanController::class, 'create'])->name('pengumuman.create');
        Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
        Route::delete('/pengumuman/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

        Route::get('/kelola-tv', [KelolaTvController::class, 'index'])->name('kelola-tv.index');


    });

    
// ======================================================
// DISPLAY TV (Flutter Build)
// ======================================================
// Display TV (Langsung load file index.html milik Flutter)
Route::get('/display/{device_code}', function ($device_code) {
    $device = Device::where('device_code', $device_code)
        ->where('is_active', true)
        ->firstOrFail();

    $device->update(['last_seen_at' => now()]);

    $path = public_path('index.html');
    if (!file_exists($path)) {
        abort(404, 'File index.html Flutter tidak ditemukan.');
    }

    $content = file_get_contents($path);

    // Cukup simpan ke localStorage atau inject query parameter dengan aman tanpa memaksa window.location.hash
    $script = "<script>
        localStorage.setItem('device_code', '{$device_code}');
    </script>";

    $content = str_replace('</body>', $script . '</body>', $content);

    return response($content, 200)->header('Content-Type', 'text/html');
})
->where('device_code', '[A-Za-z0-9\-_]+')
->name('display.tv');


// DISPLAY HEARTBEAT
Route::post('/display/{device_code}/heartbeat', function ($device_code) {
    $device = Device::where('device_code', $device_code)->first();

    if (!$device || !$device->is_active) {
        return response()->json([
            'success' => false,
            'message' => 'Perangkat TV tidak aktif atau tidak ditemukan.',
        ], 403);
    }

    $device->update(['last_seen_at' => now()]);

    return response()->json([
        'success' => true,
        'message' => 'Heartbeat berhasil.',
        'device_code' => $device->device_code,
        'server_time' => now()->utc()->toIso8601String(),
    ]);
})
->where('device_code', '[A-Za-z0-9\-_]+')
->middleware('throttle:60,1')
->name('display.heartbeat');

// ======================================================
// SUPER ADMIN
// ======================================================

Route::middleware('auth')
    ->prefix('super-admin')
    ->name('superadmin.')
    ->group(function () {

        Route::get(
            '/dashboard',
            [SuperAdminDashboardController::class, 'index']
        )->name('dashboard');

        Route::resource(
            'masjids',
            MasjidController::class
        );

        Route::resource(
            'devices',
            DeviceController::class
        );
        Route::resource(
            'users',
            UserController::class
        );
        Route::get(
            '/monitoring', [MonitoringController::class, 'index'])
            ->name('monitoring.index');
        
        Route::get(
            '/settings', [SettingsController::class, 'index'])
            ->name('settings.index');
        
    });


