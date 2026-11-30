<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

/**
 * Materi 10: Trait
 * Reusable behavior untuk pemformatan mata uang Rupiah dan pencatatan log aktivitas teater.
 */
trait CurrencyAndLogTrait
{
    public function formatRupiah(float|int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function recordTheaterLog(string $action, array $context = []): void
    {
        Log::info("[CINE-INDIE LOG] {$action}", $context);
    }
}
