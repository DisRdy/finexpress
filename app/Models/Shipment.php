<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Shipment extends Model
{
    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        'accepted' => 'Accepted',
        'picked_up' => 'Picked Up',
        'processed' => 'Processed',
        'departure' => 'Departure',
        'in_transit' => 'In Transit',
        'arrived_at_destination' => 'Arrived at Destination',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'on_hold' => 'On Hold',
        'returned' => 'Returned',
        'cancelled' => 'Cancelled',
    ];

    /**
     * @var list<string>
     */
    public const IN_TRANSIT_STATUSES = [
        'picked_up',
        'processed',
        'departure',
        'in_transit',
        'arrived_at_destination',
        'out_for_delivery',
        'air_freight',
        'sea_freight',
        'trucking',
    ];

    /**
     * @var list<string>
     */
    public const DELIVERED_STATUSES = [
        'delivered',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'legacy_wp_post_id',
        'tracking_number',
        'tracking_key',
        'service_type',
        'shipment_category',
        'sender_code',
        'sender_name',
        'sender_contact_name',
        'sender_phone',
        'sender_email',
        'sender_address',
        'sender_city',
        'receiver_name',
        'receiver_contact_person',
        'receiver_phone',
        'receiver_email',
        'receiver_address',
        'receiver_city',
        'weight',
        'length_cm',
        'width_cm',
        'height_cm',
        'dimensions',
        'volume_weight',
        'chargeable_weight',
        'pieces',
        'quantity',
        'package_description',
        'freight_mode',
        'payment_mode',
        'total_freight',
        'carrier_name',
        'agent_name',
        'type_of_shipment',
        'carrier_reference_number',
        'departure_time',
        'pickup_date',
        'pickup_time',
        'courier_name',
        'current_status',
        'shipped_at',
        'estimated_delivery_at',
        'delivered_at',
        'notes',
        'show_shipper_info',
        'show_receiver_info',
        'show_shipment_info',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'length_cm' => 'decimal:2',
            'width_cm' => 'decimal:2',
            'height_cm' => 'decimal:2',
            'dimensions' => 'array',
            'volume_weight' => 'decimal:2',
            'chargeable_weight' => 'decimal:2',
            'pieces' => 'integer',
            'quantity' => 'integer',
            'pickup_date' => 'date',
            'shipped_at' => 'datetime',
            'estimated_delivery_at' => 'datetime',
            'delivered_at' => 'datetime',
            'show_shipper_info' => 'boolean',
            'show_receiver_info' => 'boolean',
            'show_shipment_info' => 'boolean',
        ];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ShipmentHistory::class)
            ->orderByDesc('tracked_at')
            ->orderByDesc('id');
    }

    /**
     * Resolve effective shipment status from the latest Shipment History entry when present.
     */
    public function effectiveStatus(): string
    {
        $latestHistory = $this->relationLoaded('histories')
            ? $this->histories
                ->sortByDesc(fn (ShipmentHistory $history): string => sprintf(
                    '%s-%010d',
                    $history->tracked_at?->format('Y-m-d H:i:s') ?? '0000-00-00 00:00:00',
                    $history->id ?? 0
                ))
                ->first()
            : $this->histories()->first();

        return $latestHistory?->status ?: (string) ($this->current_status ?: '');
    }

    /**
     * Synchronize the stored current_status column with the latest Shipment History entry.
     */
    public function syncCurrentStatusFromHistories(bool $clearWhenEmpty = false): string
    {
        $latestHistory = $this->histories()->first();
        if (! $latestHistory) {
            if ($clearWhenEmpty && $this->current_status !== '') {
                $this->forceFill(['current_status' => ''])->save();
            }

            return $clearWhenEmpty ? '' : (string) ($this->current_status ?: '');
        }

        if ($this->current_status !== $latestHistory->status) {
            $this->forceFill(['current_status' => $latestHistory->status])->save();
        }

        return $latestHistory->status;
    }

    public static function normalizeTrackingKey(string $trackingNumber): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $trackingNumber));
    }

    /**
     * Normalize Indonesian dd/mm/yyyy date strings into Y-m-d for validation and persistence.
     */
    public static function normalizeIndonesianDate(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);
        if (! preg_match('/^(\d{2})\/?(\d{2})\/?(\d{4})$/', $trimmed, $matches)) {
            return $value;
        }

        $day = (int) $matches[1];
        $month = (int) $matches[2];
        $year = (int) $matches[3];

        if (! checkdate($month, $day, $year)) {
            return $value;
        }

        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    /**
     * Normalize time strings (including 12-hour AM/PM or HH.MM) into 24-hour HH:MM format.
     */
    public static function normalize24HourTime(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $trimmed = trim((string) preg_replace('/\s*(WITA|WIB|WIT)\s*$/i', '', $value));
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/^(\d{1,2})[:.](\d{2})(?::\d{2})?$/', $trimmed, $matches)
            || preg_match('/^(\d{2})(\d{2})$/', $trimmed, $matches)) {
            $hour = (int) $matches[1];
            $minute = (int) $matches[2];
            if ($hour >= 0 && $hour <= 23 && $minute >= 0 && $minute <= 59) {
                return sprintf('%02d:%02d', $hour, $minute);
            }
        }

        if (preg_match('/^(\d{1,2})[:.](\d{2})(?::\d{2})?\s*([AP]M)$/i', $trimmed, $matches)) {
            $hour = (int) $matches[1];
            $minute = (int) $matches[2];
            $meridiem = strtoupper($matches[3]);
            if ($hour >= 1 && $hour <= 12 && $minute >= 0 && $minute <= 59) {
                if ($meridiem === 'AM') {
                    $hour = $hour === 12 ? 0 : $hour;
                } elseif ($hour < 12) {
                    $hour += 12;
                }

                return sprintf('%02d:%02d', $hour, $minute);
            }
        }

        return $value;
    }

    /**
     * Normalize Indonesian dd/mm/yyyy date fields inside shipment form payloads.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function normalizeIndonesianDatePayload(array $input): array
    {
        $merged = [];

        if (array_key_exists('pickup_date', $input)) {
            $merged['pickup_date'] = self::normalizeIndonesianDate($input['pickup_date']);
        }

        if (array_key_exists('pickup_time', $input)) {
            $merged['pickup_time'] = self::normalize24HourTime($input['pickup_time']);
        }

        foreach (['histories', 'existing_histories'] as $group) {
            if (! is_array($input[$group] ?? null)) {
                continue;
            }

            $rows = $input[$group];
            foreach ($rows as $idx => $row) {
                if (! is_array($row)) {
                    continue;
                }
                if (array_key_exists('date', $row)) {
                    $rows[$idx]['date'] = self::normalizeIndonesianDate($row['date']);
                }
                if (array_key_exists('time', $row)) {
                    $rows[$idx]['time'] = self::normalize24HourTime($row['time']);
                }
            }
            $merged[$group] = $rows;
        }

        return $merged;
    }

    /**
     * Build the single canonical public tracking URL used by QR codes, copy links, and share text.
     */
    public static function getTrackingUrl(mixed $shipment): string
    {
        $baseUrl = rtrim((string) (config('app.receipt_tracking_base_url') ?: config('app.url')), '/');
        $path = route('tracking', [], false);

        $trackingKey = is_array($shipment)
            ? ($shipment['tracking_key'] ?? '')
            : ($shipment->tracking_key ?? '');
        $trackingNumber = is_array($shipment)
            ? ($shipment['tracking_number'] ?? '')
            : ($shipment->tracking_number ?? '');

        $normalized = trim((string) $trackingKey);
        if ($normalized === '' && trim((string) $trackingNumber) !== '') {
            $normalized = self::normalizeTrackingKey((string) $trackingNumber);
        }

        if ($normalized === '') {
            return $baseUrl.$path;
        }

        return $baseUrl.$path.'?resi='.rawurlencode($normalized);
    }

    public function statusLabel(): string
    {
        $status = $this->effectiveStatus();
        if ($status === '') {
            return '-';
        }

        if (isset(self::STATUSES[$status])) {
            return self::STATUSES[$status];
        }

        return match ($status) {
            'air_freight' => 'Air Freight',
            'sea_freight' => 'Sea Freight',
            'info_received' => 'Info Received',
            'failed_attempt' => 'Failed Attempt',
            default => ucwords(str_replace('_', ' ', $status)),
        };
    }

    public static function effectiveStatusSqlExpression(string $table = 'shipments'): string
    {
        return "COALESCE((SELECT sh.status FROM shipment_histories sh WHERE sh.shipment_id = {$table}.id ORDER BY sh.tracked_at DESC, sh.id DESC LIMIT 1), NULLIF({$table}.current_status, ''), '')";
    }

    /**
     * Compute synchronized dashboard card totals from effective statuses.
     *
     * @return array{total: int, in_transit: int, delivered: int, pending: int}
     */
    public static function dashboardStatusCounts(): array
    {
        $expr = self::effectiveStatusSqlExpression('shipments');

        $rows = DB::table('shipments')
            ->selectRaw("{$expr} as effective_status, COUNT(*) as total")
            ->groupBy('effective_status')
            ->get();

        $total = 0;
        $inTransit = 0;
        $delivered = 0;
        $pending = 0;

        foreach ($rows as $row) {
            $count = (int) $row->total;
            $status = (string) $row->effective_status;
            $total += $count;

            if (in_array($status, self::DELIVERED_STATUSES, true)) {
                $delivered += $count;
            } elseif (in_array($status, self::IN_TRANSIT_STATUSES, true)) {
                $inTransit += $count;
            } else {
                $pending += $count;
            }
        }

        return [
            'total' => $total,
            'in_transit' => $inTransit,
            'delivered' => $delivered,
            'pending' => $pending,
        ];
    }

    public function statusBadgeClass(): string
    {
        return match ($this->effectiveStatus()) {
            'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'on_hold' => 'bg-amber-50 text-amber-700 border-amber-200',
            'returned', 'cancelled', 'failed_attempt', 'exception', 'expired' => 'bg-red-50 text-fin-red border-red-200',
            'accepted', 'picked_up', 'processed', 'departure', 'in_transit', 'arrived_at_destination', 'out_for_delivery', 'air_freight', 'sea_freight', 'trucking' => 'bg-sky-50 text-fin-navy border-sky-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
