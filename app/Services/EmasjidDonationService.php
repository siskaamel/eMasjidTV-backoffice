<?php

namespace App\Services;

use App\Models\Masjid;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class EmasjidDonationService
{
    /**
     * Mengambil data donasi terbaru dari API eMasjid.
     */
    public function getRecentTransactions(
        Masjid $masjid,
        int $limit = 10,
        int $hours = 24
    ): array {
        $limit = min(max($limit, 1), 50);
        $hours = min(max($hours, 1), 720);

        $domain = trim((string) $masjid->emasjid_domain);

        if ($domain === '') {
            throw new RuntimeException(
                'Domain eMasjid untuk masjid ini belum dikonfigurasi.'
            );
        }

        $url = "https://{$domain}/api/campaign-transaction/0/recent_transactions";

        $response = Http::timeout(15)
            ->acceptJson()
            ->get($url, [
                'limit' => $limit,
                'hours' => $hours,
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'Gagal mengambil data donasi terbaru dari eMasjid. ' .
                'HTTP ' . $response->status()
            );
        }

        $result = $response->json();

        if (!is_array($result)) {
            throw new RuntimeException(
                'Response dari API eMasjid tidak valid.'
            );
        }

        if (($result['status'] ?? false) !== true) {
            throw new RuntimeException(
                $result['message'] ?? 'API eMasjid mengembalikan error.'
            );
        }

        return $result;
    }
}