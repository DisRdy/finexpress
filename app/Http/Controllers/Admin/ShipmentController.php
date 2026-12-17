<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Models\ShipmentHistory;
use App\Services\ShipmentWeightCalculator;
use App\Services\TrackingNumberGenerator;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $category = trim((string) $request->query('category', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $normalizedDateFrom = (string) Shipment::normalizeIndonesianDate($dateFrom);
        $normalizedDateTo = (string) Shipment::normalizeIndonesianDate($dateTo);

        $shipments = Shipment::query()
            ->with('histories')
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
            ->when($category !== '', function ($query) use ($category): void {
                $query->where('service_type', $category);
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->whereRaw(Shipment::effectiveStatusSqlExpression('shipments') . ' = ?', [$status]);
            })
            ->when($normalizedDateFrom !== '' && $normalizedDateTo !== '', function ($query) use ($normalizedDateFrom, $normalizedDateTo): void {
                $query->whereDate('created_at', '>=', $normalizedDateFrom)->whereDate('created_at', '<=', $normalizedDateTo);
            })
            ->when($normalizedDateFrom !== '' && $normalizedDateTo === '', function ($query) use ($normalizedDateFrom): void {
                $query->whereDate('created_at', $normalizedDateFrom);
            })
            ->when($normalizedDateFrom === '' && $normalizedDateTo !== '', function ($query) use ($normalizedDateTo): void {
                $query->whereDate('created_at', $normalizedDateTo);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.shipments.index', [
            'shipments' => $shipments,
            'search' => $search,
            'status' => $status,
            'category' => $category,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    public function create(TrackingNumberGenerator $trackingNumberGenerator): View
    {
        $isAutoTrackingEnabled = $trackingNumberGenerator->isAutoGenerationEnabled();
        $previewTrackingNumber = null;
        $trackingLimitError = null;

        if ($isAutoTrackingEnabled) {
            try {
                $previewTrackingNumber = $trackingNumberGenerator->previewNextNumber();
            } catch (RuntimeException $e) {
                $trackingLimitError = $e->getMessage();
            }
        }

        return view('admin.shipments.create', [
            'isAutoTrackingEnabled' => $isAutoTrackingEnabled,
            'autoTrackingStartYear' => TrackingNumberGenerator::autoGenerationStartYear(),
            'previewTrackingNumber' => $previewTrackingNumber,
            'trackingLimitError' => $trackingLimitError,
        ]);
    }

    public function store(
        StoreShipmentRequest $request,
        TrackingNumberGenerator $trackingNumberGenerator,
        ShipmentWeightCalculator $weightCalculator,
    ): RedirectResponse {
        $validated = $request->validated();
        $histories = $validated['histories'] ?? [];
        $isAutoTrackingEnabled = $trackingNumberGenerator->isAutoGenerationEnabled();
        unset($validated['histories']);

        if ($isAutoTrackingEnabled) {
            unset($validated['tracking_number'], $validated['tracking_key']);
        }

        $validated = $this->applyCalculatedWeights($validated, $weightCalculator);
        $validated['current_status'] = !empty($validated['current_status']) ? $validated['current_status'] : '';
        $validated['show_shipper_info'] = $request->boolean('show_shipper_info');
        $validated['show_receiver_info'] = $request->boolean('show_receiver_info');
        $validated['show_shipment_info'] = $request->boolean('show_shipment_info');

        $shipment = DB::transaction(function () use ($trackingNumberGenerator, $isAutoTrackingEnabled, $validated, $histories): Shipment {
            $trackingNumber = $isAutoTrackingEnabled
                ? $trackingNumberGenerator->allocateNextNumber()
                : trim((string) $validated['tracking_number']);
            $validated['tracking_number'] = $trackingNumber;
            $validated['tracking_key'] = Shipment::normalizeTrackingKey($trackingNumber);

            $shipment = Shipment::create($validated);

            $this->appendHistories($shipment, $histories);
            $shipment->syncCurrentStatusFromHistories();

            return $shipment;
        });

        return redirect()
            ->route('admin.shipments.edit', $shipment)
            ->with('success', $isAutoTrackingEnabled
                ? "Shipment berhasil disimpan dengan Nomor Resi resmi: {$shipment->tracking_number}"
                : "Shipment berhasil disimpan dengan Nomor Resi: {$shipment->tracking_number}")
            ->with('allocated_tracking_number', $shipment->tracking_number);
    }

    public function show(Shipment $shipment): View
    {
        $shipment->load('histories');

        return view('admin.shipments.show', [
            'shipment' => $shipment,
        ]);
    }

    public function edit(Shipment $shipment): View
    {
        $shipment->load('histories');

        return view('admin.shipments.edit', [
            'shipment' => $shipment,
        ]);
    }

    public function update(
        UpdateShipmentRequest $request,
        Shipment $shipment,
        ShipmentWeightCalculator $weightCalculator,
    ): RedirectResponse {
        $validated = $request->validated();
        $existingHistories = $validated['existing_histories'] ?? [];
        $newHistories = $validated['histories'] ?? [];
        unset($validated['existing_histories'], $validated['histories']);

        $validated = $this->applyCalculatedWeights($validated, $weightCalculator);
        if (empty($validated['current_status'])) {
            unset($validated['current_status']);
        }
        $validated['tracking_key'] = Shipment::normalizeTrackingKey($validated['tracking_number']);
        $validated['show_shipper_info'] = $request->boolean('show_shipper_info');
        $validated['show_receiver_info'] = $request->boolean('show_receiver_info');
        $validated['show_shipment_info'] = $request->boolean('show_shipment_info');

        DB::transaction(function () use ($shipment, $validated, $existingHistories, $newHistories): void {
            $shipment->update($validated);

            foreach ($existingHistories as $historyId => $item) {
                /** @var ShipmentHistory|null $history */
                $history = $shipment->histories()->whereKey((int) $historyId)->first();
                if (! $history instanceof ShipmentHistory) {
                    continue;
                }

                $datePart = $item['date'] ?? $history->tracked_at?->format('Y-m-d') ?? now()->format('Y-m-d');
                $timePart = $item['time'] ?? $history->tracked_at?->format('H:i') ?? now()->format('H:i');

                $history->update([
                    'status' => $item['status'] ?? $history->status,
                    'location' => $item['location'] ?? $item['address'] ?? null,
                    'description' => $item['remarks'] ?? null,
                    'tracked_at' => Carbon::parse("{$datePart} {$timePart}"),
                ]);
            }

            $this->appendHistories($shipment, $newHistories);
            $shipment->syncCurrentStatusFromHistories();
        });

        return back()->with('success', 'Shipment updated successfully.');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $shipment->delete();

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Shipment deleted successfully.');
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

        DB::transaction(function () use ($shipment, $validated): void {
            $exists = $shipment->histories()
                ->where('status', $validated['status'])
                ->where('tracked_at', Carbon::parse($validated['tracked_at']))
                ->where('location', $validated['location'] ?? null)
                ->exists();

            if (!$exists) {
                $shipment->histories()->create($validated);
            }

            $shipment->syncCurrentStatusFromHistories();
        });

        return back()->with('success', 'Tracking history added successfully.');
    }

    public function updateHistory(Request $request, Shipment $shipment, ShipmentHistory $history): RedirectResponse
    {
        if ($history->shipment_id !== $shipment->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'proof_url' => ['nullable', 'url', 'max:500'],
            'tracked_at' => ['required', 'date'],
        ]);

        $history->update($validated);
        $shipment->syncCurrentStatusFromHistories();

        return back()->with('success', 'Tracking history updated successfully.');
    }

    public function destroyHistory(Shipment $shipment, ShipmentHistory $history): RedirectResponse
    {
        if ($history->shipment_id !== $shipment->id) {
            abort(404);
        }

        $history->delete();
        $shipment->syncCurrentStatusFromHistories(clearWhenEmpty: true);

        return back()->with('success', 'Tracking history deleted successfully.');
    }

    /**
     * Compute and overwrite server-authoritative dimension, volume weight, and chargeable weight.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function applyCalculatedWeights(array $validated, ShipmentWeightCalculator $weightCalculator): array
    {
        unset($validated['chargeable_weight']);

        $normalizedDims = $weightCalculator->normalizeDimensions(
            $validated['dimensions'] ?? null,
            $validated['length_cm'] ?? null,
            $validated['width_cm'] ?? null,
            $validated['height_cm'] ?? null,
        );

        $validated['dimensions'] = $normalizedDims['dimensions'];
        $validated['length_cm'] = $normalizedDims['length_cm'];
        $validated['width_cm'] = $normalizedDims['width_cm'];
        $validated['height_cm'] = $normalizedDims['height_cm'];

        $calculated = $weightCalculator->calculate(
            $validated['volume_weight'] ?? null,
        );

        $validated['volume_weight'] = $calculated['volume_weight'];
        $validated['chargeable_weight'] = $calculated['chargeable_weight'];

        return $validated;
    }

    /**
     * @param  array<int, array<string, mixed>>  $histories
     */
    private function appendHistories(Shipment $shipment, array $histories): void
    {
        foreach ($histories as $item) {
            $hasContent = !empty($item['date']) || !empty($item['time']) || !empty($item['remarks']) || !empty($item['location']) || !empty($item['address']) || !empty($item['link_map']);
            if (!$hasContent) {
                continue;
            }

            $datePart = $item['date'] ?? now()->format('Y-m-d');
            $timePart = $item['time'] ?? now()->format('H:i');

            $shipment->histories()->create([
                'status' => $item['status'] ?? $shipment->current_status,
                'location' => $item['location'] ?? $item['address'] ?? null,
                'description' => $item['remarks'] ?? null,
                'proof_url' => $item['link_map'] ?? null,
                'tracked_at' => Carbon::parse("{$datePart} {$timePart}"),
            ]);
        }
    }
}
