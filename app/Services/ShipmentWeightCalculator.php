<?php

namespace App\Services;

class ShipmentWeightCalculator
{
    /**
     * Calculate chargeable weight and its source solely from manual volume weight.
     *
     * @return array{
     *     volume_weight: float|null,
     *     chargeable_weight: float|null,
     *     chargeable_source: string|null
     * }
     */
    public function calculate(mixed $volumeWeight = null): array
    {
        $volume = $this->parseNonNegativeFloat($volumeWeight);

        return [
            'volume_weight' => $volume,
            'chargeable_weight' => $volume !== null ? $this->roundOneDecimal($volume) : null,
            'chargeable_source' => $volume !== null ? 'volume' : null,
        ];
    }

    /**
     * Normalize multi-row dimension inputs and derive backward-compatible single columns from the first row.
     *
     * @return array{
     *     dimensions: list<array{length_cm: float, width_cm: float, height_cm: float}>|null,
     *     length_cm: float|null,
     *     width_cm: float|null,
     *     height_cm: float|null
     * }
     */
    public function normalizeDimensions(
        mixed $dimensionsInput = null,
        mixed $fallbackLength = null,
        mixed $fallbackWidth = null,
        mixed $fallbackHeight = null,
    ): array {
        if (is_array($dimensionsInput) && $dimensionsInput !== []) {
            $rows = array_values($dimensionsInput);
            $completeRows = [];

            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $l = self::parsePositiveFloat($row['length_cm'] ?? null);
                $w = self::parsePositiveFloat($row['width_cm'] ?? null);
                $h = self::parsePositiveFloat($row['height_cm'] ?? null);

                if ($l !== null && $w !== null && $h !== null) {
                    $completeRows[] = [
                        'length_cm' => $l,
                        'width_cm' => $w,
                        'height_cm' => $h,
                    ];
                }
            }

            $first = $completeRows[0] ?? (is_array($rows[0] ?? null) ? $rows[0] : []);

            return [
                'dimensions' => $completeRows !== [] ? $completeRows : null,
                'length_cm' => self::parsePositiveFloat($first['length_cm'] ?? null),
                'width_cm' => self::parsePositiveFloat($first['width_cm'] ?? null),
                'height_cm' => self::parsePositiveFloat($first['height_cm'] ?? null),
            ];
        }

        $l = self::parsePositiveFloat($fallbackLength);
        $w = self::parsePositiveFloat($fallbackWidth);
        $h = self::parsePositiveFloat($fallbackHeight);

        return [
            'dimensions' => ($l !== null && $w !== null && $h !== null)
                ? [['length_cm' => $l, 'width_cm' => $w, 'height_cm' => $h]]
                : null,
            'length_cm' => $l,
            'width_cm' => $w,
            'height_cm' => $h,
        ];
    }

    public function roundOneDecimal(float $value): float
    {
        return round($value, 1, PHP_ROUND_HALF_UP);
    }

    public static function formatWeight(mixed $value): ?string
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return null;
        }

        return number_format(round((float) $value, 1, PHP_ROUND_HALF_UP), 1, '.', '');
    }

    public static function formatDimension(mixed $lengthCm, mixed $widthCm, mixed $heightCm): string
    {
        $l = self::parsePositiveFloat($lengthCm);
        $w = self::parsePositiveFloat($widthCm);
        $h = self::parsePositiveFloat($heightCm);

        if ($l === null || $w === null || $h === null) {
            return '-';
        }

        $formatSide = static function (float $side): string {
            $formatted = number_format($side, 2, '.', '');
            $trimmed = rtrim(rtrim($formatted, '0'), '.');

            return $trimmed === '' ? '0' : $trimmed;
        };

        return $formatSide($l).'×'.$formatSide($w).'×'.$formatSide($h).' cm';
    }

    /**
     * @return list<string>
     */
    public static function extractDimensionLines(
        mixed $dimensions,
        mixed $fallbackLength = null,
        mixed $fallbackWidth = null,
        mixed $fallbackHeight = null,
    ): array {
        if (is_array($dimensions) && $dimensions !== []) {
            $lines = [];
            foreach ($dimensions as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $formatted = self::formatDimension(
                    $row['length_cm'] ?? null,
                    $row['width_cm'] ?? null,
                    $row['height_cm'] ?? null,
                );
                if ($formatted !== '-') {
                    $lines[] = $formatted;
                }
            }

            if ($lines !== []) {
                return $lines;
            }
        }

        $single = self::formatDimension($fallbackLength, $fallbackWidth, $fallbackHeight);

        return $single !== '-' ? [$single] : [];
    }

    public static function formatDimensions(
        mixed $dimensions,
        mixed $fallbackLength = null,
        mixed $fallbackWidth = null,
        mixed $fallbackHeight = null,
    ): string {
        $lines = self::extractDimensionLines($dimensions, $fallbackLength, $fallbackWidth, $fallbackHeight);

        return $lines !== [] ? implode("\n", $lines) : '-';
    }

    private static function parsePositiveFloat(mixed $value): ?float
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return null;
        }

        $parsed = (float) $value;

        return $parsed > 0 ? round($parsed, 2) : null;
    }

    private function parseNonNegativeFloat(mixed $value): ?float
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return null;
        }

        $parsed = (float) $value;

        return $parsed >= 0 ? $parsed : null;
    }
}
