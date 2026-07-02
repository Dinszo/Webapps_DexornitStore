<?php

namespace App\Http\Requests;

use App\Models\DigitalStock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateStockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'account_type' => 'required|in:credentials,license',
            'email' => 'nullable|email|max:255',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'license_code' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            // Check if stock can be edited (protection for sold/reserved stocks)
            $stockId = $this->route('stockId');
            if ($stockId) {
                try {
                    $stock = DigitalStock::findOrFail($stockId);
                    
                    if ($stock->status !== 'available') {
                        $validator->errors()->add('status', 'Cannot edit sold or reserved stock');
                    }
                } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                    $validator->errors()->add('stock', 'Stock not found');
                }
            }

            // Conditional validation for credentials
            if ($this->account_type === 'credentials') {
                if (empty($this->email) && empty($this->username)) {
                    $validator->errors()->add('email', 'Email or username is required for credentials');
                }
                if (empty($this->password)) {
                    $validator->errors()->add('password', 'Password is required for credentials');
                }
            } 
            // Conditional validation for license
            elseif ($this->account_type === 'license') {
                if (empty($this->license_code)) {
                    $validator->errors()->add('license_code', 'License code is required for license type');
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'account_type.required' => 'Account type is required',
            'account_type.in' => 'Account type must be either credentials or license',
            'email.email' => 'Email must be a valid email address',
            'email.max' => 'Email must not exceed 255 characters',
            'username.string' => 'Username must be a string',
            'username.max' => 'Username must not exceed 255 characters',
            'password.string' => 'Password must be a string',
            'password.max' => 'Password must not exceed 255 characters',
            'license_code.string' => 'License code must be a string',
            'license_code.max' => 'License code must not exceed 255 characters',
            'notes.string' => 'Notes must be a string',
            'notes.max' => 'Notes must not exceed 1000 characters',
        ];
    }
}
