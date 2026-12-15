<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->hasMany(ShipmentHistory::class)->orderByDesc('tracked_at');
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
        if (! preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $trimmed, $matches)) {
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

        foreach (['histories', 'existing_histories'] as $group) {
            if (! is_array($input[$group] ?? null)) {
                continue;
            }

            $rows = $input[$group];
            foreach ($rows as $idx => $row) {
                if (is_array($row) && array_key_exists('date', $row)) {
                    $rows[$idx]['date'] = self::normalizeIndonesianDate($row['date']);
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
        if (isset(self::STATUSES[$this->current_status])) {
            return self::STATUSES[$this->current_status];
        }

        return match ($this->current_status) {
            'air_freight' => 'Air Freight',
            'sea_freight' => 'Sea Freight',
            'info_received' => 'Info Received',
            'failed_attempt' => 'Failed Attempt',
            default => ucwords(str_replace('_', ' ', $this->current_status ?? 'accepted')),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->current_status) {
            'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'on_hold' => 'bg-amber-50 text-amber-700 border-amber-200',
            'returned', 'cancelled', 'failed_attempt' => 'bg-red-50 text-fin-red border-red-200',
            'accepted', 'picked_up', 'in_transit', 'arrived_at_destination', 'out_for_delivery', 'air_freight', 'sea_freight' => 'bg-sky-50 text-fin-navy border-sky-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
