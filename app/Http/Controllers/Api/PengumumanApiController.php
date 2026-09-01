<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content;

class PengumumanApiController extends Controller
{
    public function index($masjidId)
    {
        try {
            // Validasi sederhana jika masjidId kosong atau bukan angka
            if (!$masjidId || !is_numeric($masjidId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Masjid tidak valid.'
                ], 400);
            }

            // Ambil data content/pengumuman berdasarkan masjid_id yang aktif
            $contents = Content::where('masjid_id', $masjidId)
                ->where('is_active', true)
                ->orderBy('order_number', 'asc') // Urutkan berdasarkan order_number jika ada
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data pengumuman.',
                'data' => $contents
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }
}