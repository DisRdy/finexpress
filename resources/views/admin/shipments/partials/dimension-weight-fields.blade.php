@props([
    'shipment' => null,
    'dimensionColClass' => '',
    'volumeColClass' => '',
    'chargeableColClass' => 'md:col-span-2',
])

@php
    $volumeVal = old('volume_weight', $shipment?->volume_weight);

    $oldDimensions = old('dimensions');
    if (is_array($oldDimensions) && $oldDimensions !== []) {
        $dimensionRows = array_values($oldDimensions);
    } elseif (is_array($shipment?->dimensions) && $shipment->dimensions !== []) {
        $dimensionRows = array_values($shipment->dimensions);
    } elseif ($shipment?->length_cm !== null || $shipment?->width_cm !== null || $shipment?->height_cm !== null) {
        $dimensionRows = [[
            'length_cm' => $shipment->length_cm,
            'width_cm' => $shipment->width_cm,
            'height_cm' => $shipment->height_cm,
        ]];
    } else {
        $dimensionRows = [[
            'length_cm' => null,
            'width_cm' => null,
            'height_cm' => null,
        ]];
    }

    $formatDimInput = static function (mixed $val): string {
        if ($val === null || $val === '' || ! is_numeric($val)) {
            return '';
        }

        $trimmed = rtrim(rtrim(number_format((float) $val, 2, '.', ''), '0'), '.');

        return $trimmed === '' ? '' : $trimmed;
    };

    $calculator = app(\App\Services\ShipmentWeightCalculator::class);
    $initialCalc = $calculator->calculate($volumeVal);

    $initialChargeableDisplay = $initialCalc['chargeable_weight'] !== null
        ? \App\Services\ShipmentWeightCalculator::formatWeight($initialCalc['chargeable_weight'])
        : '-';

    $initialSourceLabel = $initialCalc['chargeable_source'] === 'volume'
        ? 'Mengikuti Volume Weight'
        : '';
@endphp

<div class="{{ $dimensionColClass }}" data-dimensions-container data-next-index="{{ count($dimensionRows) }}">
    <label for="dimension_length_0" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
        Dimensi
    </label>

    <div class="space-y-2" data-dimension-rows>
        @foreach ($dimensionRows as $idx => $dimRow)
            <div class="flex items-center gap-1.5 sm:gap-2 flex-nowrap" data-dimension-row data-row-index="{{ $idx }}">
                <input @if ($idx === 0) id="dimension_length_0" @endif
                       name="dimensions[{{ $idx }}][length_cm]"
                       data-dim-side="length"
                       type="number" step="0.01" min="0.01"
                       value="{{ $formatDimInput($dimRow['length_cm'] ?? null) }}"
                       placeholder="P" aria-label="Panjang (cm)"
                       class="w-full min-w-[44px] flex-1 rounded-xl border-slate-200 bg-fin-surface px-2 sm:px-3 py-2.5 text-sm text-center text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                <span class="text-sm font-bold text-slate-400 shrink-0 select-none" aria-hidden="true">&times;</span>
                <input name="dimensions[{{ $idx }}][width_cm]"
                       data-dim-side="width"
                       type="number" step="0.01" min="0.01"
                       value="{{ $formatDimInput($dimRow['width_cm'] ?? null) }}"
                       placeholder="L" aria-label="Lebar (cm)"
                       class="w-full min-w-[44px] flex-1 rounded-xl border-slate-200 bg-fin-surface px-2 sm:px-3 py-2.5 text-sm text-center text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                <span class="text-sm font-bold text-slate-400 shrink-0 select-none" aria-hidden="true">&times;</span>
                <input name="dimensions[{{ $idx }}][height_cm]"
                       data-dim-side="height"
                       type="number" step="0.01" min="0.01"
                       value="{{ $formatDimInput($dimRow['height_cm'] ?? null) }}"
                       placeholder="T" aria-label="Tinggi (cm)"
                       class="w-full min-w-[44px] flex-1 rounded-xl border-slate-200 bg-fin-surface px-2 sm:px-3 py-2.5 text-sm text-center text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
                <span class="text-xs font-bold text-slate-500 shrink-0 select-none">cm</span>

                @if ($idx === 0)
                    <button type="button" data-add-dimension-row
                            aria-label="Tambah baris dimensi" title="Tambah baris dimensi"
                            class="w-9 h-[42px] shrink-0 inline-flex items-center justify-center rounded-xl bg-fin-navy text-white hover:bg-fin-navy-dark transition-colors shadow-sm font-bold text-base">
                        +
                    </button>
                @else
                    <button type="button" data-remove-dimension-row
                            aria-label="Hapus baris dimensi" title="Hapus baris dimensi"
                            class="w-9 h-[42px] shrink-0 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-fin-red hover:bg-red-50 transition-colors font-bold text-base">
                        &minus;
                    </button>
                @endif
            </div>
            @error("dimensions.{$idx}.length_cm") <p class="text-xs text-fin-red">{{ $message }}</p> @enderror
            @error("dimensions.{$idx}.width_cm") <p class="text-xs text-fin-red">{{ $message }}</p> @enderror
            @error("dimensions.{$idx}.height_cm") <p class="text-xs text-fin-red">{{ $message }}</p> @enderror
        @endforeach
    </div>

    <template data-dimension-row-template>
        <div class="flex items-center gap-1.5 sm:gap-2 flex-nowrap" data-dimension-row data-row-index="__INDEX__">
            <input name="dimensions[__INDEX__][length_cm]"
                   data-dim-side="length"
                   type="number" step="0.01" min="0.01"
                   value=""
                   placeholder="P" aria-label="Panjang (cm)"
                   class="w-full min-w-[44px] flex-1 rounded-xl border-slate-200 bg-fin-surface px-2 sm:px-3 py-2.5 text-sm text-center text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
            <span class="text-sm font-bold text-slate-400 shrink-0 select-none" aria-hidden="true">&times;</span>
            <input name="dimensions[__INDEX__][width_cm]"
                   data-dim-side="width"
                   type="number" step="0.01" min="0.01"
                   value=""
                   placeholder="L" aria-label="Lebar (cm)"
                   class="w-full min-w-[44px] flex-1 rounded-xl border-slate-200 bg-fin-surface px-2 sm:px-3 py-2.5 text-sm text-center text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
            <span class="text-sm font-bold text-slate-400 shrink-0 select-none" aria-hidden="true">&times;</span>
            <input name="dimensions[__INDEX__][height_cm]"
                   data-dim-side="height"
                   type="number" step="0.01" min="0.01"
                   value=""
                   placeholder="T" aria-label="Tinggi (cm)"
                   class="w-full min-w-[44px] flex-1 rounded-xl border-slate-200 bg-fin-surface px-2 sm:px-3 py-2.5 text-sm text-center text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
            <span class="text-xs font-bold text-slate-500 shrink-0 select-none">cm</span>
            <button type="button" data-remove-dimension-row
                    aria-label="Hapus baris dimensi" title="Hapus baris dimensi"
                    class="w-9 h-[42px] shrink-0 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white text-fin-red hover:bg-red-50 transition-colors font-bold text-base">
                &minus;
            </button>
        </div>
    </template>

    @error('length_cm') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
    @error('width_cm') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
    @error('height_cm') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
</div>

<div class="{{ $volumeColClass }}">
    <label for="volume_weight" class="block text-xs font-bold uppercase tracking-wider text-fin-charcoal mb-1.5">
        Volume Weight (kg)
    </label>
    <div class="relative">
        <input id="volume_weight" name="volume_weight" type="number" step="0.01" min="0"
               value="{{ $formatDimInput($volumeVal) }}"
               placeholder="e.g. 12.5"
               class="w-full rounded-xl border-slate-200 bg-fin-surface px-4 pr-11 py-2.5 text-sm text-fin-charcoal focus:border-fin-navy focus:ring-fin-navy">
        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-xs font-bold text-slate-400">KG</span>
    </div>
    @error('volume_weight') <p class="mt-1 text-xs text-fin-red">{{ $message }}</p> @enderror
</div>

<div class="{{ $chargeableColClass }}">
    <div data-chargeable-weight-card
         class="rounded-xl border border-slate-400 bg-slate-100 px-4 py-3 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-extrabold tracking-wider uppercase text-fin-navy leading-tight">CHARGEABLE WEIGHT</p>
            <p class="text-xs font-medium text-slate-500 mt-0.5">Berat Akhir / Tagihan Pengiriman</p>
        </div>
        <div class="flex items-baseline gap-1.5 shrink-0">
            <span data-chargeable-weight-value
                  class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 leading-none">{{ $initialChargeableDisplay }}</span>
            <span class="text-sm font-extrabold uppercase text-fin-navy leading-none">KG</span>
        </div>
    </div>
    <p data-chargeable-source-label
       class="mt-1.5 text-xs font-medium text-slate-500 {{ $initialSourceLabel === '' ? 'hidden' : '' }}">{{ $initialSourceLabel }}</p>
</div>
