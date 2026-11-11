<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $masjid = $user->masjid;

        if (!$masjid) {
            abort(404, 'Masjid untuk user ini tidak ditemukan.');
        }

        $activityLogs = ActivityLog::with('user')
            ->where('masjid_id', $masjid->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.activity-log.index', compact(
            'user',
            'masjid',
            'activityLogs'
        ));
    }
}