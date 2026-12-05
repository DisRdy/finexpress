<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $resi = trim((string) $request->query('resi', ''));
        $shipment = null;

        if ($resi !== '') {
            $key = Shipment::normalizeTrackingKey($resi);

            $shipment = Shipment::query()
                ->with('histories')
                ->where('tracking_key', $key)
                ->orWhere('tracking_number', $resi)
                ->first();
        }

        return view('tracking', [
            'resi' => $resi,
            'shipment' => $shipment,
        ]);
    }
}
