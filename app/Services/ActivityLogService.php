<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    /**
     * Mencatat aktivitas pengguna.
     */
    public static function log(
        string $activity,
        ?string $description = null,
        ?array $details = null,
        ?int $masjidId = null,
        ?Request $request = null
    ): ActivityLog {
        $user = Auth::user();

        if ($masjidId === null && $user) {
            $masjidId = $user->masjid_id;
        }

        return ActivityLog::create([
            'user_id' => $user?->id,
            'masjid_id' => $masjidId,
            'activity' => $activity,
            'description' => $description,
            'details' => $details,
            'ip_address' => $request?->ip(),
        ]);
    }
}
