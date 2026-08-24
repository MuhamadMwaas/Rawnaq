<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * "Buy now" (spec §8): a single product+variant line ordered directly from
 * the product page, bypassing the cart.
 */
class BuyNowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:20', 'regex:/^[\d\s+\-()]{7,15}$/'],
            'customer_city' => ['nullable', 'string', 'max:80'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_phone' => preg_replace('/[\s\-()]/', '', (string) $this->input('customer_phone')),
        ]);
    }
}
