<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $shipments = Shipment::query()
            ->when($search !== '', function ($query) use ($search): void {
                $key = Shipment::normalizeTrackingKey($search);
                $query->where(function ($q) use ($search, $key): void {
                    $q->where('tracking_key', 'like', "%{$key}%")
                        ->orWhere('tracking_number', 'like', "%{$search}%")
                        ->orWhere('sender_name', 'like', "%{$search}%")
                        ->orWhere('receiver_name', 'like', "%{$search}%")
                        ->orWhere('receiver_city', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('current_status', $status);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.shipments.index', [
            'shipments' => $shipments,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.shipments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateShipment($request);
        $validated['tracking_key'] = Shipment::normalizeTrackingKey($validated['tracking_number']);

        $shipment = Shipment::create($validated);

        return redirect()
            ->route('admin.shipments.edit', $shipment)
            ->with('success', 'Data pengiriman berhasil ditambahkan.');
    }

    public function edit(Shipment $shipment): View
    {
        $shipment->load('histories');

        return view('admin.shipments.edit', [
            'shipment' => $shipment,
        ]);
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $this->validateShipment($request, $shipment->id);
        $validated['tracking_key'] = Shipment::normalizeTrackingKey($validated['tracking_number']);

        $shipment->update($validated);

        return back()->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $shipment->delete();

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Data pengiriman berhasil dihapus.');
    }

    public function storeHistory(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'proof_url' => ['nullable', 'url', 'max:500'],
            'tracked_at' => ['required', 'date'],
        ]);

        $shipment->histories()->create($validated);
        $shipment->update(['current_status' => $validated['status']]);

        return back()->with('success', 'Riwayat tracking berhasil ditambahkan.');
    }

    public function destroyHistory(Shipment $shipment, ShipmentHistory $history): RedirectResponse
    {
        if ($history->shipment_id !== $shipment->id) {
            abort(404);
        }

        $history->delete();

        return back()->with('success', 'Riwayat tracking berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateShipment(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'tracking_number' => [
                'required',
                'string',
                'max:60',
                Rule::unique('shipments', 'tracking_number')->ignore($ignoreId),
            ],
            'service_type' => ['nullable', 'string', 'max:20'],
            'current_status' => ['required', 'string', 'max:30'],
            'sender_name' => ['nullable', 'string', 'max:255'],
            'sender_phone' => ['nullable', 'string', 'max:40'],
            'sender_city' => ['nullable', 'string', 'max:100'],
            'sender_address' => ['nullable', 'string'],
            'receiver_name' => ['nullable', 'string', 'max:255'],
            'receiver_phone' => ['nullable', 'string', 'max:40'],
            'receiver_city' => ['nullable', 'string', 'max:100'],
            'receiver_address' => ['nullable', 'string'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'pieces' => ['nullable', 'integer', 'min:1'],
            'package_description' => ['nullable', 'string', 'max:255'],
            'freight_mode' => ['nullable', 'string', 'max:40'],
            'courier_name' => ['nullable', 'string', 'max:80'],
            'agent_name' => ['nullable', 'string', 'max:80'],
            'carrier_reference_number' => ['nullable', 'string', 'max:120'],
            'shipped_at' => ['nullable', 'date'],
            'estimated_delivery_at' => ['nullable', 'date'],
            'delivered_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
