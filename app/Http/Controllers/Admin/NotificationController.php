<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Device;
use App\Models\NotificationRead;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Mengambil seluruh notifikasi untuk user yang sedang login.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $masjid = $user?->masjid;

        $notifications = collect();

        if (!$masjid) {
            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI TV OFFLINE
        |--------------------------------------------------------------------------
        */

        $devices = $masjid->devices()->get();

        foreach ($devices as $device) {

            if (!$device->isOnline()) {

                $notifications->push([
                    'key' => 'device_offline_' . $device->id,
                    'type' => 'warning',
                    'icon' => 'fa-tv',
                    'title' => 'TV tidak terhubung',
                    'message' => $device->nama . ' sedang offline.',
                    'url' => route('admin.kelola-tv.index'),
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI KONTEN TERBARU
        |--------------------------------------------------------------------------
        */

        $latestContents = Content::where(
            'masjid_id',
            $masjid->id
        )
        ->latest()
        ->limit(3)
        ->get();


        foreach ($latestContents as $content) {

            $notifications->push([
                'key' => 'content_' . $content->id,
                'type' => 'info',
                'icon' => 'fa-bullhorn',
                'title' => 'Konten terbaru',
                'message' => $content->title,
                'url' => route('admin.pengumuman.index'),
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL STATUS READ
        |--------------------------------------------------------------------------
        */

        $notificationKeys = $notifications
            ->pluck('key')
            ->values();


        $readNotifications = NotificationRead::where(
            'user_id',
            $user->id
        )
        ->whereIn(
            'notification_key',
            $notificationKeys
        )
        ->whereNotNull('read_at')
        ->pluck('notification_key')
        ->flip();


        /*
        |--------------------------------------------------------------------------
        | TAMBAHKAN STATUS READ / UNREAD
        |--------------------------------------------------------------------------
        */

        $notifications = $notifications->map(
            function ($notification) use ($readNotifications) {

                $notification['is_read'] =
                    $readNotifications->has(
                        $notification['key']
                    );

                return $notification;
            }
        );


        /*
        |--------------------------------------------------------------------------
        | HITUNG UNREAD
        |--------------------------------------------------------------------------
        */

        $unreadCount = $notifications
            ->where('is_read', false)
            ->count();


        return response()->json([
            'notifications' => $notifications->values(),
            'unread_count' => $unreadCount,
        ]);
    }


    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(
        Request $request,
        string $notificationKey
    ) {
        $user = $request->user();

        $masjid = $user?->masjid;

        if (!$masjid) {
            abort(404, 'Masjid tidak ditemukan.');
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI NOTIFICATION KEY
        |--------------------------------------------------------------------------
        |
        | Kita hanya memperbolehkan key yang memang berasal
        | dari notifikasi milik masjid user.
        |
        */

        $isValid = false;


        /*
        |--------------------------------------------------------------------------
        | DEVICE OFFLINE
        |--------------------------------------------------------------------------
        */

        if (
            str_starts_with(
                $notificationKey,
                'device_offline_'
            )
        ) {

            $deviceId = str_replace(
                'device_offline_',
                '',
                $notificationKey
            );


            $isValid = Device::where(
                'id',
                $deviceId
            )
            ->where(
                'masjid_id',
                $masjid->id
            )
            ->exists();
        }


        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        if (
            str_starts_with(
                $notificationKey,
                'content_'
            )
        ) {

            $contentId = str_replace(
                'content_',
                '',
                $notificationKey
            );


            $isValid = Content::where(
                'id',
                $contentId
            )
            ->where(
                'masjid_id',
                $masjid->id
            )
            ->exists();
        }


        /*
        |--------------------------------------------------------------------------
        | KEY TIDAK VALID
        |--------------------------------------------------------------------------
        */

        if (!$isValid) {
            abort(404, 'Notifikasi tidak ditemukan.');
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN STATUS READ
        |--------------------------------------------------------------------------
        */

        NotificationRead::updateOrCreate(

            [
                'user_id' => $user->id,
                'notification_key' => $notificationKey,
            ],

            [
                'read_at' => now(),
            ]

        );


        return response()->json([
            'success' => true,
            'notification_key' => $notificationKey,
        ]);
    }
}