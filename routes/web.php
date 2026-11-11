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
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\RunningTextController;

use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\MasjidController;
use App\Http\Controllers\SuperAdmin\DeviceController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\MonitoringController;
use App\Http\Controllers\SuperAdmin\SettingsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// ======================================================
// HALAMAN UTAMA
// ======================================================

Route::get('/', function () {
    return redirect('/login-admin');
});


// ======================================================
// LOGIN ADMIN
// ======================================================

// Halaman Login
// Jika sudah login, middleware guest akan mencegah akses
Route::middleware('guest')->group(function () {

    Route::get(
        '/login-admin',
        [LoginController::class, 'showLoginForm']
    )->name('login.admin');

    Route::post(
        '/login-admin',
        [LoginController::class, 'login']
    )->name('login');
});


// ======================================================
// RESET PASSWORD
// ======================================================

Route::middleware('guest')->group(function () {

    // Form lupa password
    Route::get(
        '/forgot-password',
        [ForgotPasswordController::class, 'showForm']
    )->name('password.request');

    // Kirim link reset password
    Route::post(
        '/forgot-password',
        [ForgotPasswordController::class, 'sendResetLink']
    )->name('password.email');

    // Form reset password
    Route::get(
        '/reset-password/{token}',
        [ResetPasswordController::class, 'showForm']
    )->name('password.reset');

    // Proses reset password
    Route::post(
        '/reset-password',
        [ResetPasswordController::class, 'reset']
    )->name('password.update');
});


// ======================================================
// LOGOUT
// ======================================================

Route::post(
    '/logout',
    [LoginController::class, 'logout']
)
    ->middleware('auth')
    ->name('logout');


// ======================================================
// VERIFIKASI GANTI PASSWORD
// ======================================================

// Verifikasi ganti password dari link email
// Tidak perlu login
Route::get(
    '/account/password/verify/{token}',
    [AccountController::class, 'verifyPasswordChange']
)->name('account.password.verify');


// ======================================================
// AREA ADMIN
// ======================================================

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        // ==================================================
        // DASHBOARD
        // ==================================================

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('dashboard');


        // ==================================================
        // SEARCH
        // ==================================================

        Route::get(
            '/search',
            [SearchController::class, 'index']
        )->name('search');


        // ==================================================
        // NOTIFICATIONS
        // ==================================================

        Route::get(
            '/notifications',
            [NotificationController::class, 'index']
        )->name('notifications.index');

        Route::post(
            '/notifications/{notificationKey}/read',
            [NotificationController::class, 'markAsRead']
        )->name('notifications.read');


        // ==================================================
        // AKUN ADMIN
        // ==================================================

        // Halaman Profil Admin
        Route::get(
            '/account',
            [AccountController::class, 'profile']
        )->name('account.index');

        // Halaman Form Ganti Password
        Route::get(
            '/account/password',
            [AccountController::class, 'passwordForm']
        )->name('account.password.edit');

        // Proses permintaan ganti password
        Route::put(
            '/account/password',
            [AccountController::class, 'requestPasswordChange']
        )->name('account.password.update');


        // ==================================================
        // PENGATURAN MASJID
        // ==================================================

        Route::get(
            '/settings',
            [SettingController::class, 'index']
        )->name('settings.index');

        Route::put(
            '/settings',
            [SettingController::class, 'update']
        )->name('settings.update');


        // ==================================================
        // IDENTITAS MASJID
        // ==================================================

        Route::get(
            '/settings/identitas',
            [SettingController::class, 'identitas']
        )->name('settings.identitas');

        Route::put(
            '/settings/identitas',
            [SettingController::class, 'updateIdentitas']
        )->name('settings.identitas.update');


        // ==================================================
        // WAKTU SHOLAT
        // ==================================================

        Route::get(
            '/settings/waktu-sholat',
            [SettingController::class, 'waktuSholat']
        )->name('settings.waktu-sholat');

        Route::put(
            '/settings/waktu-sholat',
            [SettingController::class, 'updateWaktuSholat']
        )->name('settings.waktu-sholat.update');


        // ==================================================
        // TAMPILAN MODE SHOLAT
        // ==================================================

        Route::get(
            '/settings/tampilan-mode-sholat',
            [SettingController::class, 'tampilanModeSholat']
        )->name('settings.tampilan-mode-sholat');

        Route::put(
            '/settings/tampilan-mode-sholat',
            [SettingController::class, 'updateTampilanModeSholat']
        )->name('settings.tampilan-mode-sholat.update');


        // ==================================================
        // PENGUMUMAN
        // ==================================================

        Route::get(
            '/pengumuman',
            [PengumumanController::class, 'index']
        )->name('pengumuman.index');

        Route::get(
            '/pengumuman/create',
            [PengumumanController::class, 'create']
        )->name('pengumuman.create');

        Route::post(
            '/pengumuman',
            [PengumumanController::class, 'store']
        )->name('pengumuman.store');

        Route::get(
            '/pengumuman/{id}/edit',
            [PengumumanController::class, 'edit']
        )->name('pengumuman.edit');

        Route::put(
            '/pengumuman/{id}',
            [PengumumanController::class, 'update']
        )->name('pengumuman.update');

        Route::post(
            '/pengumuman/{id}/move-up',
            [PengumumanController::class, 'moveUp']
        )->name('pengumuman.move-up');

        Route::post(
            '/pengumuman/{id}/move-down',
            [PengumumanController::class, 'moveDown']
        )->name('pengumuman.move-down');

        Route::delete(
            '/pengumuman/{id}',
            [PengumumanController::class, 'destroy']
        )->name('pengumuman.destroy');


        // ==================================================
        // KELOLA TV
        // ==================================================

        Route::get(
            '/kelola-tv',
            [KelolaTvController::class, 'index']
        )->name('kelola-tv.index');

        Route::put(
            '/kelola-tv/theme',
            [KelolaTvController::class, 'updateTheme']
        )->name('kelola-tv.update-theme');


        // Preview TV
        Route::get(
            '/kelola-tv/preview/{device_code}',
            function ($device_code) {

                $user = request()->user();

                $device = $user->masjid
                    ->devices()
                    ->where('device_code', $device_code)
                    ->where('is_active', true)
                    ->firstOrFail();

                return redirect()->route(
                    'display.tv',
                    $device->device_code
                );
            }
        )->name('kelola-tv.preview');


        // ==================================================
        // ACTIVITY LOG
        // ==================================================

        Route::get(
            '/activity-log',
            [ActivityLogController::class, 'index']
        )->name('activity-log.index');


        // ==================================================
        // RUNNING TEXT
        // ==================================================

        Route::get(
            '/running-text',
            [RunningTextController::class, 'index']
        )->name('running-text.index');

        Route::get(
            '/running-text/create',
            [RunningTextController::class, 'create']
        )->name('running-text.create');

        Route::post(
            '/running-text',
            [RunningTextController::class, 'store']
        )->name('running-text.store');

        Route::get(
            '/running-text/{id}/edit',
            [RunningTextController::class, 'edit']
        )->name('running-text.edit');

        Route::put(
            '/running-text/{id}',
            [RunningTextController::class, 'update']
        )->name('running-text.update');

        Route::delete(
            '/running-text/{id}',
            [RunningTextController::class, 'destroy']
        )->name('running-text.destroy');

    });


// ======================================================
// DISPLAY TV
// ======================================================

// Display TV
Route::get(
    '/display/{device_code}',
    function ($device_code) {

        $device = Device::where('device_code', $device_code)
            ->where('is_active', true)
            ->firstOrFail();

        $device->update([
            'last_seen_at' => now()
        ]);

        $path = public_path('index.html');

        if (!file_exists($path)) {
            abort(
                404,
                'File index.html Flutter tidak ditemukan.'
            );
        }

        $content = file_get_contents($path);

        // Simpan device_code ke localStorage
        $script = "<script>
            localStorage.setItem('device_code', '{$device_code}');
        </script>";

        $content = str_replace(
            '</body>',
            $script . '</body>',
            $content
        );

        return response(
            $content,
            200
        )->header(
            'Content-Type',
            'text/html'
        );
    }
)
    ->where(
        'device_code',
        '[A-Za-z0-9\-_]+'
    )
    ->name('display.tv');


// ======================================================
// DISPLAY HEARTBEAT
// ======================================================

Route::post(
    '/display/{device_code}/heartbeat',
    function ($device_code) {

        $device = Device::where(
            'device_code',
            $device_code
        )->first();

        if (!$device || !$device->is_active) {

            return response()->json([
                'success' => false,
                'message' => 'Perangkat TV tidak aktif atau tidak ditemukan.',
            ], 403);
        }

        $device->update([
            'last_seen_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Heartbeat berhasil.',
            'device_code' => $device->device_code,
            'server_time' => now()->utc()->toIso8601String(),
        ]);
    }
)
    ->where(
        'device_code',
        '[A-Za-z0-9\-_]+'
    )
    ->middleware('throttle:60,1')
    ->name('display.heartbeat');


// ======================================================
// SUPER ADMIN
// ======================================================

Route::middleware('auth')
    ->prefix('super-admin')
    ->name('superadmin.')
    ->group(function () {


        // Dashboard Super Admin
        Route::get(
            '/dashboard',
            [SuperAdminDashboardController::class, 'index']
        )->name('dashboard');


        // CRUD Masjid
        Route::resource(
            'masjids',
            MasjidController::class
        );


        // CRUD Device
        Route::resource(
            'devices',
            DeviceController::class
        );


        // CRUD User
        Route::resource(
            'users',
            UserController::class
        );

 
        // Monitoring
        Route::get(
            '/monitoring',
            [MonitoringController::class, 'index']
        )->name('monitoring.index');


        // Settings Super Admin
        Route::get(
            '/settings',
            [SettingsController::class, 'index']
        )->name('settings.index');

    });