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