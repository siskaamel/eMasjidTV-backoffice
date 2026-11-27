<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\Api\DisplayController;
use App\Http\Controllers\Api\PrayerScheduleController;
use App\Http\Controllers\Api\PengumumanApiController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\RunningTextApiController;
use App\Http\Controllers\SuperAdmin\MasjidController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Api\AppUpdateController;

Route::get('/display/device/{deviceCode}', [
    DisplayController::class,
    'device'
]);

Route::get('/display/masjid/{masjidId}', [
    DisplayController::class,
    'masjid'
]);

Route::get('/display/clock', [
    DisplayController::class,
    'clock'
]);

Route::post('/display/pair', [
    DisplayController::class, 
    'pair'
]);


Route::post('/display/heartbeat/{deviceCode}', [
    DisplayController::class,
    'heartbeat'
]);

Route::post(
    '/prayer-schedules/{masjidId}/sync',
    [PrayerScheduleController::class, 'sync']
);

Route::get(
    '/prayer-schedules/{masjidId}/today',
    [PrayerScheduleController::class, 'today']
);

Route::get('/prayer-schedules/{masjidId}/range', [PrayerScheduleController::class, 'range']);

Route::post('/broadcasting/auth', function (\Illuminate\Http\Request $request) {
    return Broadcast::auth($request);
});

Route::get('/masjid/{masjidId}/pengumuman', [PengumumanApiController::class, 'index']);

Route::get('/masjid/{masjidId}/running-text', [RunningTextApiController::class, 'index']);

Route::get('/display/media/{path}', function (string $path) {

    if (!Storage::disk('public')->exists($path)) {
        return response()->json([
            'success' => false,
            'message' => 'File tidak ditemukan.',
        ], 404);
    }

    $file = Storage::disk('public')->path($path);

    return Response::file($file, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => '*',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->where('path', '.*');

Route::get('/donations/recent/{masjidId}', [DonationController::class, 'recent']);

Route::get('/wilayah/kabupaten/{kodeProvinsi}', [MasjidController::class, 'kabupaten']);

Route::get('/wilayah/kecamatan/{kodeKabupaten}', [MasjidController::class, 'kecamatan']);

/*
|--------------------------------------------------------------------------
| APP UPDATE (OTA)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:device')->group(function () {

    Route::get(
        '/app-update/check',
        [AppUpdateController::class, 'check']
    )->name('api.app-update.check');

    Route::get(
        '/app-update/download/{id}',
        [AppUpdateController::class, 'download']
    )->whereNumber('id')
     ->name('api.app-update.download');

});

/*
|--------------------------------------------------------------------------
| APP RELEASE MANAGEMENT (SUPER ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'superadmin'])
    ->prefix('admin/app-releases')
    ->name('api.admin.app-releases.')
    ->group(function () {

        Route::post('/upload', [
            AppUpdateController::class,
            'upload'
        ])->name('upload');

        Route::post('/{id}/activate', [
            AppUpdateController::class,
            'activate'
        ])->whereNumber('id')
          ->name('activate');

    });

/*
|--------------------------------------------------------------------------
| DEBUG PHP UPLOAD CONFIG (SEMENTARA)
|--------------------------------------------------------------------------
*/


    Route::middleware('auth:sanctum')->get('/debug/php-upload-config', function () {
    return response()->json([
        'sapi' => PHP_SAPI,
        'php_version' => PHP_VERSION,
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'memory_limit' => ini_get('memory_limit'),
        'max_execution_time' => ini_get('max_execution_time'),
        'max_input_time' => ini_get('max_input_time'),
        'loaded_ini' => php_ini_loaded_file(),
        'fileinfo_loaded' => extension_loaded('fileinfo'),
        'finfo_class_exists' => class_exists(\finfo::class),
        'scanned_ini' => php_ini_scanned_files(),
        'extension_dir' => ini_get('extension_dir'),
        'fileinfo_ini' => ini_get('fileinfo'),
    ]);
});