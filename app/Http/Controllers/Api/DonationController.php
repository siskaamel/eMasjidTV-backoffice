<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Masjid;
use App\Services\EmasjidDonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class DonationController extends Controller
{
    public function recent(Request $request, int $masjidId): JsonResponse
    {
        $masjid = Masjid::findOrFail($masjidId);

        $limit = min((int) $request->query('limit', 10), 50);
        $hours = min((int) $request->query('hours', 24), 720);

        try{
            $service = new EmasjidDonationService();

            return response()->json($service->getRecentTransactions(
                $masjid,
                $limit,
                $hours
            )
            );
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
       
