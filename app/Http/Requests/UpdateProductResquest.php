<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductResquest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'name' => ['required', 'string', 'max:255'],

            'description' => ['nullable', 'string'],

            'cost_price' => ['required', 'numeric', 'min:0'],

            'sell_price' => ['required', 'numeric', 'min:0'],

            'stock' => ['required', 'integer', 'min:0'],

            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($this->product)],

            'featured' => ['boolean'],

            'is_active' => ['boolean'],
        ];
    }
}
