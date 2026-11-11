<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RunningText;

class RunningTextApiController extends Controller
{
    public function index($masjidId)
    {
        try {
            if (!$masjidId || !is_numeric($masjidId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Masjid tidak valid.'
                ], 400);
            }

            $runningTexts = RunningText::where('masjid_id', $masjidId)
                ->where('is_active', true)
                ->orderBy('order_number')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data teks berjalan.',
                'data' => $runningTexts
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }
}