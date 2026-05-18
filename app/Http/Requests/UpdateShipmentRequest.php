<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status'   => ['required', 'in:pending,in_transit,delivered,cancelled'],
            'carrier'  => ['required', 'string', 'max:100'],
            'cost'     => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'weight'   => ['required', 'numeric', 'min:0.01'],
            'length'   => ['required', 'numeric', 'min:0.01'],
            'width'    => ['required', 'numeric', 'min:0.01'],
            'height'   => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:1000'],

            'sender_name'    => ['required', 'string', 'max:150'],
            'sender_address' => ['required', 'string', 'max:255'],
            'sender_city'    => ['required', 'string', 'max:100'],
            'sender_state'   => ['required', 'string', 'max:100'],
            'sender_zip'     => ['required', 'string', 'max:20'],
            'sender_country' => ['required', 'string', 'max:60'],

            'recipient_name'    => ['required', 'string', 'max:150'],
            'recipient_address' => ['required', 'string', 'max:255'],
            'recipient_city'    => ['required', 'string', 'max:100'],
            'recipient_state'   => ['required', 'string', 'max:100'],
            'recipient_zip'     => ['required', 'string', 'max:20'],
            'recipient_country' => ['required', 'string', 'max:60'],

            'estimated_delivery_date' => ['nullable', 'date'],
            'actual_delivery_date'    => ['nullable', 'date'],
        ];
    }
}
