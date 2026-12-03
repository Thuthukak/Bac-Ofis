<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeliveryNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id'        => 'required|exists:clients,id',
            'invoice_id'       => 'nullable|exists:invoices,id',
            'estimate_id'     => 'nullable|exists:estimates,id',
            'delivery_date'    => 'required|date',
            'status'           => 'nullable|in:draft,pending,delivered,cancelled',
            'delivery_address' => 'nullable|string',
            'notes'            => 'nullable|string',
            'received_by'      => 'nullable|string|max:255',
            'received_date'    => 'nullable|date',

            'items'                    => 'required|array|min:1',
            'items.*.service_id'       => 'nullable|exists:services,id',
            'items.*.description'      => 'required|string|max:255',
            'items.*.quantity'         => 'required|numeric|min:0.01',
            'items.*.unit'             => 'nullable|string|max:30',
            'items.*.unit_price'       => 'nullable|numeric|min:0',
        ];
    }
}