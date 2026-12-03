<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id'        => 'sometimes|required|exists:clients,id',
            'invoice_id'       => 'nullable|exists:invoices,id',
            'estimate_id'     => 'nullable|exists:estimates,id',
            'delivery_date'    => 'sometimes|required|date',
            'status'           => 'nullable|in:draft,pending,delivered,cancelled',
            'delivery_address' => 'nullable|string',
            'notes'            => 'nullable|string',
            'received_by'      => 'nullable|string|max:255',
            'received_date'    => 'nullable|date',

            'items'                    => 'sometimes|array|min:1',
            'items.*.service_id'       => 'nullable|exists:services,id',
            'items.*.description'      => 'required_with:items|string|max:255',
            'items.*.quantity'         => 'required_with:items|numeric|min:0.01',
            'items.*.unit'             => 'nullable|string|max:30',
            'items.*.unit_price'       => 'nullable|numeric|min:0',
        ];
    }
}