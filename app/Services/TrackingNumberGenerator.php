<?php

namespace App\Services;

use App\Models\ShipmentCounter;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TrackingNumberGenerator
{
    public const COMPANY_PREFIX = 'FN 2000';

    public const MAX_SEQUENCE = 9999;

    public static function autoGenerationStartYear(): int
    {
        return (int) config('app.auto_tracking_start_year', 2027);
    }

    public function isAutoGenerationEnabled(?int $year = null): bool
    {
        $year ??= $this->currentYear();

        return $year >= self::autoGenerationStartYear();
    }

    public function currentYear(): int
    {
        return (int) now($this->timezone())->format('Y');
    }

    public function format(int $year, int $sequence): string
    {
        if ($sequence < 1 || $sequence > self::MAX_SEQUENCE) {
            throw new RuntimeException("Nomor urut resi {$sequence} melebihi batas valid (0001-9999).");
        }

        $twoDigitYear = str_pad((string) ($year % 100), 2, '0', STR_PAD_LEFT);
        $paddedSequence = str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

        return sprintf('%s %s%s', self::COMPANY_PREFIX, $twoDigitYear, $paddedSequence);
    }

    public function previewNextNumber(?int $year = null): string
    {
        $year ??= $this->currentYear();
        $lastNumber = (int) (ShipmentCounter::query()->where('year', $year)->value('last_number') ?? 0);
        $nextNumber = $lastNumber + 1;

        if ($nextNumber > self::MAX_SEQUENCE) {
            throw new RuntimeException("Nomor urut resi untuk tahun {$year} telah mencapai batas maksimum (9999).");
        }

        return $this->format($year, $nextNumber);
    }

    public function allocateNextNumber(?int $year = null): string
    {
        $year ??= $this->currentYear();

        return DB::transaction(function () use ($year): string {
            $now = now($this->timezone());

            DB::table('shipment_counters')->insertOrIgnore([
                'year' => $year,
                'last_number' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            /** @var ShipmentCounter $counter */
            $counter = ShipmentCounter::query()
                ->where('year', $year)
                ->lockForUpdate()
                ->firstOrFail();

            if ($counter->last_number >= self::MAX_SEQUENCE) {
                throw ValidationException::withMessages([
                    'tracking_number' => "Nomor urut resi untuk tahun {$year} telah mencapai batas maksimum (9999). Tidak dapat membuat nomor resi baru.",
                ]);
            }

            $nextNumber = $counter->last_number + 1;
            $counter->update(['last_number' => $nextNumber]);

            return $this->format($year, $nextNumber);
        });
    }

    private function timezone(): string
    {
        return (string) config('app.timezone', 'Asia/Makassar');
    }
}
