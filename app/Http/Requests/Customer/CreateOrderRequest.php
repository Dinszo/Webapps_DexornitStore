<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Tidak ada item dalam pesanan.',
            'items.array' => 'Format item tidak valid.',
            'items.min' => 'Pesanan harus memiliki minimal 1 item.',
            'items.*.variant_id.required' => 'Varian produk harus dipilih.',
            'items.*.variant_id.exists' => 'Varian produk tidak valid.',
            'items.*.quantity.required' => 'Kuantitas harus diisi.',
            'items.*.quantity.integer' => 'Kuantitas harus berupa angka.',
            'items.*.quantity.min' => 'Kuantitas minimal 1.',
        ];
    }
}
