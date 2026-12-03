<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstimateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'expiry_date' => 'nullable|date|after_or_equal:today',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string|max:1000',

            'selectedServices' => 'required|array|min:1',
            'selectedServices.*.id' => 'required|integer|exists:services,id',
            'selectedServices.*.price' => 'required|numeric|min:0',

            'totalEstimate' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'selectedServices.required' => 'Please select at least one service.',
            'selectedServices.min' => 'Please select at least one service.',
            'totalEstimate.required' => 'A total amount is required.',
        ];
    }
}