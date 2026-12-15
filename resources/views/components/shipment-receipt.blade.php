@props([
    'shipment',
])

@php
    $get = static fn (string $key, mixed $default = null): mixed => is_array($shipment)
        ? ($shipment[$key] ?? $default)
        : ($shipment->{$key} ?? $default);

    $safeText = static function (mixed $value): string {
        if ($value === null) {
            return '-';
        }
        $trimmed = trim((string) $value);
        if ($trimmed === '' || in_array(strtolower($trimmed), ['null', 'undefined'], true)) {
            return '-';
        }

        return $trimmed;
    };

    $formatCity = static function (mixed $city, mixed $code = null) use ($safeText): string {
        $cityText = $safeText($city);
        if ($cityText === '-') {
            return '-';
        }

        $cityUpper = mb_strtoupper($cityText, 'UTF-8');
        $codeText = $safeText($code);

        if ($codeText !== '-') {
            return $cityUpper.' ('.mb_strtoupper($codeText, 'UTF-8').')';
        }

        return $cityUpper;
    };

    $indonesianMonths = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $calculator = app(\App\Services\ShipmentWeightCalculator::class);

    $trackingNumber = $safeText($get('tracking_number'));

    $rawWeight = $get('actual_weight') ?? $get('weight');
    $rawVolume = $get('volume_weight');
    $rawDimensions = $get('dimensions');
    $lengthCm = $get('length_cm') ?? $get('length');
    $widthCm = $get('width_cm') ?? $get('width');
    $heightCm = $get('height_cm') ?? $get('height');
    $rawQty = $get('quantity') ?? $get('pieces');

    $calculatedWeights = $calculator->calculate($rawVolume);

    $chargeableNum = \App\Services\ShipmentWeightCalculator::formatWeight(
        $calculatedWeights['chargeable_weight']
    );
    $chargeableDisplay = $chargeableNum ?? '-';

    $originDisplay = $formatCity($get('sender_city'), $get('origin_code'));
    $destinationDisplay = $formatCity($get('receiver_city'), $get('destination_code'));

    $shipperName = $safeText($get('sender_name'));
    $shipperContact = $safeText($get('sender_contact_name'));
    $shipperAddress = $safeText($get('sender_address'));
    $shipperPhone = $safeText($get('sender_phone'));

    $receiverName = $safeText($get('receiver_name'));
    $receiverContact = $safeText($get('receiver_contact_person'));
    $receiverAddress = $safeText($get('receiver_address'));
    $receiverPhone = $safeText($get('receiver_phone'));

    $rawPickupDate = $get('pickup_date');
    $rawPickupTime = $safeText($get('pickup_time'));
    $pickupDisplay = '-';

    if ($rawPickupDate !== null && $rawPickupDate !== '') {
        try {
            $dt = $rawPickupDate instanceof \Carbon\CarbonInterface
                ? $rawPickupDate->copy()->setTimezone('Asia/Makassar')
                : \Carbon\Carbon::parse((string) $rawPickupDate, 'Asia/Makassar')->setTimezone('Asia/Makassar');
            $monthName = $indonesianMonths[(int) $dt->format('n')] ?? $dt->format('M');
            $pickupDisplay = $dt->format('j').' '.$monthName.' '.$dt->format('Y');

            if ($rawPickupTime !== '-') {
                $cleanTime = preg_replace('/\s*(WITA|WIB|WIT)\s*$/i', '', $rawPickupTime) ?? $rawPickupTime;
                $cleanTime = trim($cleanTime);
                if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $cleanTime)) {
                    $cleanTime = substr($cleanTime, 0, 5);
                }
                if ($cleanTime !== '') {
                    $pickupDisplay .= ', '.$cleanTime.' WITA';
                }
            }
        } catch (\Throwable) {
            $pickupDisplay = $safeText($rawPickupDate);
        }
    } elseif ($rawPickupTime !== '-') {
        $cleanTime = trim((string) preg_replace('/\s*(WITA|WIB|WIT)\s*$/i', '', $rawPickupTime));
        $pickupDisplay = $cleanTime !== '' ? $cleanTime.' WITA' : '-';
    }

    $typeOfShipment = $safeText($get('type_of_shipment'));
    $serviceType = $safeText($get('service_type'));
    $productName = $safeText($get('package_description'));

    $qtyDisplay = ($rawQty !== null && $rawQty !== '' && is_numeric($rawQty) && (int) $rawQty > 0)
        ? ((int) $rawQty).' Koli'
        : '-';

    $dimensionLines = \App\Services\ShipmentWeightCalculator::extractDimensionLines($rawDimensions, $lengthCm, $widthCm, $heightCm);
    if ($dimensionLines === []) {
        $fallbackDimText = $safeText($get('dimension'));
        $dimensionLines = $fallbackDimText !== '-' ? [$fallbackDimText] : [];
    }
    $isMultiDimension = count($dimensionLines) > 1;
    $dimensionDisplay = $dimensionLines !== [] ? implode("\n", $dimensionLines) : '-';

    $actualNum = \App\Services\ShipmentWeightCalculator::formatWeight($rawWeight);
    $actualWeightDisplay = $actualNum !== null ? $actualNum.' KG' : '-';

    $volumeNum = \App\Services\ShipmentWeightCalculator::formatWeight($rawVolume);
    $volumeWeightDisplay = $volumeNum !== null ? $volumeNum.' KG' : '-';

    $trackingBaseUrl = rtrim((string) (config('app.receipt_tracking_base_url') ?: config('app.url')), '/').route('tracking', [], false);
    $qrTrackingUrl = \App\Models\Shipment::getTrackingUrl($shipment);
@endphp

<article {{ $attributes->merge([
    'class' => 'fin-receipt-a6',
    'aria-label' => 'FIN Express Shipment Air Waybill A6',
    'data-tracking-base-url' => $trackingBaseUrl,
]) }}>
    <!-- A. HEADER -->
    <header class="receipt-header">
        <div class="logo-frame">
            <img src="{{ asset('images/receipt-logo.svg') }}" alt="FIN Express Logo">
        </div>
        <div class="header-shipment-block">
            <span class="header-shipment-label">SHIPMENT Air waybill</span>
            <span class="header-shipment-value" id="tracking-number" data-receipt-field="tracking_number">{{ $trackingNumber }}</span>
        </div>
    </header>

    <!-- C. CHARGEABLE WEIGHT - MOST DOMINANT ELEMENT -->
    <section class="chargeable-hero" aria-label="Chargeable Weight">
        <div class="cw-label-group">
            <span class="cw-title">CHARGEABLE WEIGHT</span>
            <span class="cw-sub">Berat Akhir / Tagihan Pengiriman</span>
        </div>
        <div class="cw-value-group">
            <span class="cw-number" data-receipt-field="chargeable_weight">{{ $chargeableDisplay }}</span>
            <span class="cw-unit">KG</span>
        </div>
    </section>

    <!-- ORIGIN - DESTINATION ROUTE -->
    <section class="route-section" aria-label="Origin and Destination Route">
        <div class="route-labels">
            <span class="route-label">ORIGIN</span>
            <span class="route-label">DESTINATION</span>
        </div>
        <div class="route-line-row">
            <span class="route-city origin" data-receipt-field="origin">{{ $originDisplay }}</span>
            <div class="route-track" aria-hidden="true">
                <span class="route-dot-origin"></span>
                <span class="route-connector"></span>
                <span class="route-dot-dest"></span>
            </div>
            <span class="route-city destination" data-receipt-field="destination">{{ $destinationDisplay }}</span>
        </div>
    </section>

    <!-- D & E. SHIPPER & RECEIVER INFORMATION -->
    <section class="parties-grid" aria-label="Shipper and Receiver Information">
        <div class="party-card">
            <div class="party-card-head">SHIPPER INFORMATION</div>
            <div class="party-card-body">
                <div class="party-name" data-receipt-field="sender_name">{{ $shipperName }}</div>
                <div class="party-address" data-receipt-field="sender_address">{{ $shipperAddress }}</div>
                <div class="party-contact" data-receipt-field="sender_contact_name">{{ $shipperContact }}</div>
                <div class="party-phone" data-receipt-field="sender_phone">{{ $shipperPhone }}</div>
            </div>
        </div>

        <div class="party-card">
            <div class="party-card-head">RECEIVER INFORMATION</div>
            <div class="party-card-body">
                <div class="party-name" data-receipt-field="receiver_name">{{ $receiverName }}</div>
                <div class="party-address" data-receipt-field="receiver_address">{{ $receiverAddress }}</div>
                <div class="party-contact" data-receipt-field="receiver_contact_person">{{ $receiverContact }}</div>
                <div class="party-phone" data-receipt-field="receiver_phone">{{ $receiverPhone }}</div>
            </div>
        </div>
    </section>

    <!-- F. SHIPMENT DETAILS (8 OPERATIONAL FIELDS) -->
    <section class="details-section" aria-label="Shipment Details">
        <div class="details-head">SHIPMENT DETAILS</div>
        <div class="details-grid">
            <!-- BARIS 1 -->
            <div class="detail-cell">
                <span class="detail-label">Pickup Date &amp; Time</span>
                <span class="detail-val" data-receipt-field="pickup_datetime">{{ $pickupDisplay }}</span>
            </div>
            <div class="detail-cell">
                <span class="detail-label">Type of Shipment</span>
                <span class="detail-val sans" data-receipt-field="type_of_shipment">{{ $typeOfShipment }}</span>
            </div>
            <div class="detail-cell">
                <span class="detail-label">Service</span>
                <span class="detail-val sans highlight" data-receipt-field="service_type">{{ $serviceType }}</span>
            </div>

            <!-- BARIS 2 -->
            <div class="detail-cell">
                <span class="detail-label">Produk</span>
                <span class="detail-val sans product-clamp" data-receipt-field="package_description">{{ $productName }}</span>
            </div>
            <div class="detail-cell">
                <span class="detail-label">QTY</span>
                <span class="detail-val" data-receipt-field="quantity">{{ $qtyDisplay }}</span>
            </div>
            <div class="detail-cell detail-cell--dimension">
                <span class="detail-label">DimensiON</span>
                @if ($isMultiDimension)
                    <span class="detail-val dimension-list is-multi" data-receipt-field="dimension">
                        @foreach ($dimensionLines as $dimLine)
                            <span class="dim-item">{{ $dimLine }}</span>
                        @endforeach
                    </span>
                @else
                    <span class="detail-val dimension-list" data-receipt-field="dimension">{{ $dimensionDisplay }}</span>
                @endif
            </div>

            <!-- BARIS 3 -->
            <div class="detail-cell">
                <span class="detail-label">ACTUAL Weight</span>
                <span class="detail-val" data-receipt-field="actual_weight">{{ $actualWeightDisplay }}</span>
            </div>
            <div class="detail-cell">
                <span class="detail-label">Volume Weight</span>
                <span class="detail-val" data-receipt-field="volume_weight">{{ $volumeWeightDisplay }}</span>
            </div>
        </div>
    </section>

    <!-- G. FOOTER -->
    <footer class="receipt-footer">
        <div class="footer-left">
            <div class="footer-info-label">For more information please call :</div>
            <div class="footer-contact-grid">
                <span class="footer-contact-label">WA</span>
                <span class="footer-contact-colon">:</span>
                <span class="footer-contact-value">+62 81337537671</span>
                <span class="footer-contact-label">Website</span>
                <span class="footer-contact-colon">:</span>
                <span class="footer-contact-value"><a href="https://finexpress.co.id" target="_blank" rel="noopener noreferrer">finexpress.co.id</a></span>
            </div>
        </div>
        <div class="footer-qr-wrap">
            <div class="footer-qr-text">SCAN<br>TRACKING</div>
            <img class="receipt-qr-img" data-qr-url="{{ $qrTrackingUrl }}" alt="QR Code Tracking FIN Express">
        </div>
    </footer>
</article>
