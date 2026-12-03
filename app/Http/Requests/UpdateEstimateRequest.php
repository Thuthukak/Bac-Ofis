<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEstimateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string|max:1000',

            'selectedServices' => 'sometimes|array|min:1',
            'selectedServices.*.id' => 'required_with:selectedServices|integer|exists:services,id',
            'selectedServices.*.price' => 'required_with:selectedServices|numeric|min:0',

            'totalEstimate' => 'sometimes|numeric|min:0',
        ];
    }
}