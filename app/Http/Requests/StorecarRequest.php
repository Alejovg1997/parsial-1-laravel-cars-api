<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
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
            'brand' => 'required|string|min:2|max:100',
            'model' => 'required|string|min:1|max:100',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'color' => 'required|string|min:3|max:50',
            'price' => 'required|numeric|min:0|max:1000000',
            'is_available' => 'required|boolean',
            'barcode' => 'nullable|string|min:3|max:50'
        ];
    }
}

