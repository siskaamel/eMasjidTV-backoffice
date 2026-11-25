<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppRelease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AppUpdateController extends Controller
{
    /**
     * Memeriksa apakah tersedia pembaruan aplikasi.
     */
    public function check(Request $request)
    {
        $validated = $request->validate([
            'version_code' => ['required', 'integer', 'min:1'],
        ]);

        $installedVersion = (int) $validated['version_code'];

        $release = AppRelease::where('platform', 'android_tv')
            ->where('is_active', true)
            ->orderByDesc('version_code')
            ->first();

        if (!$release) {
            return response()->json([
                'success' => true,
                'update_available' => false,
                'message' => 'Belum ada pembaruan aplikasi.',
            ]);
        }

        $updateAvailable =
            $release->version_code > $installedVersion;

        return response()->json([
            'success' => true,
            'update_available' => $updateAvailable,

            'data' => $updateAvailable ? [
                'id' => $release->id,
                'version_name' => $release->version_name,
                'version_code' => $release->version_code,
                'apk_size' => $release->apk_size,
                'apk_sha256' => $release->apk_sha256,
                'changelog' => $release->changelog,

                'download_url' => route(
                    'api.app-update.download',
                    ['id' => $release->id]
                ),
            ] : null,
        ]);
    }

    /**
     * Mengunduh APK rilis aktif.
     */
    public function download(int $id)
    {
        $release = AppRelease::where('id', $id)
            ->where('platform', 'android_tv')
            ->where('is_active', true)
            ->first();

        if (!$release) {
            return response()->json([
                'success' => false,
                'message' => 'Rilis aplikasi tidak ditemukan atau tidak aktif.',
            ], 404);
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($release->apk_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File APK tidak ditemukan di server.',
            ], 404);
        }

        return response()->download(
            $disk->path($release->apk_path),
            'eMasjidTV-update.apk',
            [
                'Content-Type' => 'application/vnd.android.package-archive',
                'Cache-Control' => 'no-store, private',
            ]
        );
    }
    /**
 * Mengunggah APK rilis baru.
 * Rilis baru tidak langsung diaktifkan.
 */
public function upload(Request $request)
{
    $validated = $request->validate([
        'version_name' => ['required', 'string', 'max:30'],
        'version_code' => [
            'required',
            'integer',
            'min:1',
            'unique:app_releases,version_code',
        ],
        'changelog' => ['nullable', 'string', 'max:5000'],
        'apk' => [
            'required',
            'file',
            'max:307200',
            'extensions:apk',
        ],
    ]);

    $latestVersion = AppRelease::where('platform', 'android_tv')
    ->max('version_code');

if (
    $latestVersion !== null &&
    (int) $validated['version_code'] <= (int) $latestVersion
) {
    return response()->json([
        'success' => false,
        'message' => 'Version code harus lebih tinggi dari rilis sebelumnya.',
    ], 422);
}

    $file = $request->file('apk');

    // Hitung ukuran dan SHA-256 dari APK asli.
    $apkSize = $file->getSize();
    $apkHash = hash_file('sha256', $file->getRealPath());

    // Simpan di storage/app/app-updates.
    $apkPath = $file->store('app-updates', 'local');

    if (!$apkPath) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menyimpan file APK.',
        ], 500);
    }

    try {
        $release = AppRelease::create([
            'version_name' => $validated['version_name'],
            'version_code' => $validated['version_code'],
            'platform' => 'android_tv',
            'apk_path' => $apkPath,
            'apk_size' => $apkSize,
            'apk_sha256' => $apkHash,
            'changelog' => $validated['changelog'] ?? null,
            'is_active' => false,
            'created_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'APK berhasil diunggah. Rilis belum diaktifkan.',
            'data' => [
                'id' => $release->id,
                'version_name' => $release->version_name,
                'version_code' => $release->version_code,
                'apk_size' => $release->apk_size,
                'apk_sha256' => $release->apk_sha256,
                'is_active' => $release->is_active,
            ],
        ], 201);

    } catch (\Throwable $e) {
        Storage::disk('local')->delete($apkPath);
        throw $e;
    }
}

/**
 * Mengaktifkan satu rilis dan menonaktifkan rilis sebelumnya.
 */
public function activate(int $id)
{
    $release = AppRelease::where('platform', 'android_tv')
        ->findOrFail($id);

    DB::transaction(function () use ($release) {
        AppRelease::where('platform', 'android_tv')
            ->update(['is_active' => false]);

        $release->update(['is_active' => true]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Rilis berhasil diaktifkan.',
        'data' => [
            'id' => $release->id,
            'version_name' => $release->version_name,
            'version_code' => $release->version_code,
            'is_active' => true,
        ],
    ]);
}
}
