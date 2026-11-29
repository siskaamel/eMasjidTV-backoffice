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

    // Ambil nama file saja untuk mencegah akses ke luar folder APK.
    $fileName = basename($release->apk_path);

    $filePath = storage_path('app/app-updates/' . $fileName);

    // Periksa keberadaan dan keterbacaan file secara langsung.
    if (!is_file($filePath) || !is_readable($filePath)) {
        return response()->json([
            'success' => false,
            'message' => 'File APK tidak ditemukan di server.',
        ], 404);
    }

    return response()->download(
        $filePath,
        'eMasjidTV-update.apk',
        [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-store, private',
        ]
    );
}

    /**
 * Mengunggah APK rilis baru.
 * dan langsung diaktifkan.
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

    // Pastikan version code selalu lebih tinggi dari rilis sebelumnya.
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

    // Pastikan file benar-benar merupakan upload yang valid.
    if (!$file || !$file->isValid()) {
        return response()->json([
            'success' => false,
            'message' => 'File APK tidak valid atau gagal diunggah.',
        ], 422);
    }

    // Periksa signature awal file ZIP.
    // APK Android menggunakan format ZIP.
    $handle = fopen($file->getPathname(), 'rb');

    if ($handle === false) {
        return response()->json([
            'success' => false,
            'message' => 'File APK tidak dapat dibaca.',
        ], 422);
    }

    $signature = fread($handle, 4);
    fclose($handle);

    if ($signature !== "PK\x03\x04") {
        return response()->json([
            'success' => false,
            'message' => 'Isi file bukan arsip APK/ZIP yang dikenali.',
        ], 422);
    }

    // Siapkan folder penyimpanan tanpa menggunakan Laravel Storage.
    $directory = storage_path('app/app-updates');

    if (
        !is_dir($directory) &&
        !mkdir($directory, 0755, true) &&
        !is_dir($directory)
    ) {
        return response()->json([
            'success' => false,
            'message' => 'Folder penyimpanan APK tidak dapat dibuat.',
        ], 500);
    }

    // Buat nama file unik agar tidak menimpa rilis lain.
    $apkFileName = 'eMasjidTV-build-'
        . $validated['version_code']
        . '-'
        . bin2hex(random_bytes(8))
        . '.apk';

    $apkPath = 'app-updates/' . $apkFileName;
    $destination = $directory . DIRECTORY_SEPARATOR . $apkFileName;

    // Pindahkan file upload langsung menggunakan fungsi PHP.
    if (!move_uploaded_file($file->getPathname(), $destination)) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menyimpan file APK ke server.',
        ], 500);
    }

    try {
        $apkSize = filesize($destination);
        $apkHash = hash_file('sha256', $destination);

        if ($apkSize === false || $apkHash === false) {
            throw new \RuntimeException('Gagal membaca informasi file APK.');
        }

        $release = DB::transaction(function () use (
    $validated,
    $apkPath,
    $apkSize,
    $apkHash,
    $request
) {
    AppRelease::where('platform', 'android_tv')
        ->update(['is_active' => false]);

    return AppRelease::create([
        'version_name' => $validated['version_name'],
        'version_code' => $validated['version_code'],
        'platform' => 'android_tv',
        'apk_path' => $apkPath,
        'apk_size' => $apkSize,
        'apk_sha256' => $apkHash,
        'changelog' => $validated['changelog'] ?? null,
        'is_active' => true,
        'created_by' => $request->user()->id,
    ]);
});

        return response()->json([
            'success' => true,
            'message' => 'APK berhasil diunggah dan langsung diaktifkan.',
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
        // Hapus file jika penyimpanan data rilis ke database gagal.
        if (file_exists($destination)) {
            @unlink($destination);
        }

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
