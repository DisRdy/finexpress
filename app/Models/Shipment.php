<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'legacy_wp_post_id',
        'tracking_number',
        'tracking_key',
        'service_type',
        'sender_name',
        'sender_phone',
        'sender_address',
        'sender_city',
        'receiver_name',
        'receiver_phone',
        'receiver_address',
        'receiver_city',
        'weight',
        'pieces',
        'package_description',
        'freight_mode',
        'payment_mode',
        'carrier_name',
        'agent_name',
        'carrier_reference_number',
        'courier_name',
        'current_status',
        'shipped_at',
        'estimated_delivery_at',
        'delivered_at',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'pieces' => 'integer',
            'shipped_at' => 'datetime',
            'estimated_delivery_at' => 'datetime',
            'delivered_at' => 'datetime',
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

    public function statusLabel(): string
    {
        return match ($this->current_status) {
            'delivered' => 'Delivered',
            'out_for_delivery' => 'Out for Delivery',
            'in_transit' => 'In Transit',
            'air_freight' => 'Air Freight',
            'sea_freight' => 'Sea Freight',
            'info_received' => 'Info Received',
            'failed_attempt' => 'Failed Attempt',
            default => ucwords(str_replace('_', ' ', $this->current_status ?? 'pending')),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->current_status) {
            'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'out_for_delivery', 'in_transit', 'air_freight', 'sea_freight' => 'bg-sky-50 text-fin-navy border-sky-200',
            'failed_attempt' => 'bg-red-50 text-fin-red border-red-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
