<?php

namespace App\Http\Requests;

use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merged = Shipment::normalizeIndonesianDatePayload($this->all());

        if ($this->filled('tracking_number')) {
            $merged['tracking_key'] = Shipment::normalizeTrackingKey((string) $this->input('tracking_number'));
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $shipment = $this->route('shipment');

        return [
            'tracking_number' => [
                'required',
                'string',
                'max:60',
                'regex:/^[A-Za-z0-9\-\s]+$/',
                Rule::unique('shipments', 'tracking_number')->ignore($shipment?->id),
            ],
            'tracking_key' => [
                'required',
                'string',
                'max:60',
                Rule::unique('shipments', 'tracking_key')->ignore($shipment?->id),
            ],
            'service_type' => ['nullable', 'string', 'max:20'],
            'shipment_category' => ['nullable', 'string', 'max:80'],
            'current_status' => ['nullable', 'string', 'max:30'],
            'sender_code' => ['nullable', 'string', 'max:10'],
            'sender_name' => ['nullable', 'string', 'max:255'],
            'sender_contact_name' => ['nullable', 'string', 'max:255'],
            'sender_phone' => ['nullable', 'string', 'max:40'],
            'sender_email' => ['nullable', 'email', 'max:150'],
            'sender_address' => ['nullable', 'string'],
            'sender_city' => ['nullable', 'string', 'max:100'],
            'receiver_name' => ['nullable', 'string', 'max:255'],
            'receiver_contact_person' => ['nullable', 'string', 'max:255'],
            'receiver_phone' => ['nullable', 'string', 'max:40'],
            'receiver_email' => ['nullable', 'email', 'max:150'],
            'receiver_address' => ['nullable', 'string'],
            'receiver_city' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'volume_weight' => ['nullable', 'numeric', 'min:0'],
            'length_cm' => ['nullable', 'numeric', 'gt:0'],
            'width_cm' => ['nullable', 'numeric', 'gt:0'],
            'height_cm' => ['nullable', 'numeric', 'gt:0'],
            'dimensions' => ['nullable', 'array'],
            'dimensions.*.length_cm' => ['nullable', 'numeric', 'gt:0'],
            'dimensions.*.width_cm' => ['nullable', 'numeric', 'gt:0'],
            'dimensions.*.height_cm' => ['nullable', 'numeric', 'gt:0'],
            'pieces' => ['nullable', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'package_description' => ['nullable', 'string', 'max:255'],
            'freight_mode' => ['nullable', 'string', 'max:40'],
            'payment_mode' => ['nullable', 'string', 'max:30'],
            'total_freight' => ['nullable', 'string', 'max:60'],
            'carrier_name' => ['nullable', 'string', 'max:80'],
            'agent_name' => ['nullable', 'string', 'max:80'],
            'type_of_shipment' => ['nullable', 'string', 'max:80'],
            'carrier_reference_number' => ['nullable', 'string', 'max:120'],
            'departure_time' => ['nullable', 'string', 'max:20'],
            'pickup_date' => ['nullable', 'date'],
            'pickup_time' => ['nullable', 'string', 'max:20'],
            'courier_name' => ['nullable', 'string', 'max:80'],
            'estimated_delivery_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'show_shipper_info' => ['nullable', 'boolean'],
            'show_receiver_info' => ['nullable', 'boolean'],
            'show_shipment_info' => ['nullable', 'boolean'],
            'histories' => ['nullable', 'array'],
            'histories.*.date' => ['nullable', 'date'],
            'histories.*.time' => ['nullable', 'string', 'max:20'],
            'histories.*.status' => ['nullable', 'string', 'max:30'],
            'histories.*.remarks' => ['nullable', 'string', 'max:1000'],
            'histories.*.address' => ['nullable', 'string', 'max:255'],
            'histories.*.location' => ['nullable', 'string', 'max:255'],
            'histories.*.link_map' => ['nullable', 'url', 'max:500'],
            'existing_histories' => ['nullable', 'array'],
            'existing_histories.*.date' => ['nullable', 'date'],
            'existing_histories.*.time' => ['nullable', 'string', 'max:20'],
            'existing_histories.*.status' => ['nullable', 'string', 'max:30'],
            'existing_histories.*.remarks' => ['nullable', 'string', 'max:1000'],
            'existing_histories.*.address' => ['nullable', 'string', 'max:255'],
            'existing_histories.*.location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
