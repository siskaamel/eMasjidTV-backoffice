<?php

namespace App\Console\Commands;

use App\Events\DonationUpdated;
use App\Models\Masjid;
use App\Services\EmasjidDonationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Throwable;

class CheckRecentDonations extends Command
{
    protected $signature = 'donations:check';

    protected $description = 'Mengecek donasi terbaru dari eMasjid dan broadcast jika ada perubahan';

    public function handle(EmasjidDonationService $service): int
    {
        $masjids = Masjid::query()
            ->whereNotNull('emasjid_domain')
            ->where('emasjid_domain', '!=', '')
            ->get();

        foreach ($masjids as $masjid) {
            try {
                $result = $service->getRecentTransactions(
                    $masjid,
                    10,
                    24
                );

                $transactions = $result['data']['transactions'] ?? [];

                if (!is_array($transactions)) {
                    $transactions = [];
                }

                $signature = md5(
                    json_encode($transactions)
                );

                $cacheKey = 'donations_signature_masjid_' . $masjid->id;

                $previousSignature = Cache::get($cacheKey);

                /*
                 * Pertama kali pengecekan:
                 * simpan signature saja.
                 *
                 * Jangan langsung broadcast semua data lama
                 * ketika aplikasi baru dijalankan.
                 */
                if ($previousSignature === null) {
                    Cache::put(
                        $cacheKey,
                        $signature,
                        now()->addDays(7)
                    );

                    $this->info(
                        "Masjid {$masjid->id}: signature awal disimpan."
                    );

                    continue;
                }

                /*
                 * Tidak ada perubahan.
                 */
                if ($previousSignature === $signature) {
                    $this->info(
                        "Masjid {$masjid->id}: tidak ada perubahan."
                    );

                    continue;
                }

                /*
                 * Ada perubahan.
                 */
                Cache::put(
                    $cacheKey,
                    $signature,
                    now()->addDays(7)
                );

                event(new DonationUpdated(
                    $masjid->id,
                    $transactions
                ));

                $this->info(
                    "Masjid {$masjid->id}: donasi berubah, event dikirim."
                );
            } catch (Throwable $e) {
                $this->error(
                    "Masjid {$masjid->id}: {$e->getMessage()}"
                );
            }
        }

        return self::SUCCESS;
    }
}