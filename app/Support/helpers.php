<?php

use App\Models\Shipment;

if (! function_exists('getTrackingUrl')) {
    /**
     * Canonical public tracking URL for QR code, copy link, and share text.
     */
    function getTrackingUrl(mixed $shipment): string
    {
        return Shipment::getTrackingUrl($shipment);
    }
}
