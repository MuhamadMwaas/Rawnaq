<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /** Rate limiting is applied at the route (10/min, spec §15). */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            // Lenient but not empty: digits/spaces/+/-, 7–15 chars, normalized.
            'customer_phone' => ['required', 'string', 'max:20', 'regex:/^[\d\s+\-()]{7,15}$/'],
            'customer_city' => ['nullable', 'string', 'max:80'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->input('customer_name')),
            // Normalize phone to digits for storage consistency (spec §15).
            'customer_phone' => preg_replace('/[\s\-()]/', '', (string) $this->input('customer_phone')),
        ]);
    }
}
