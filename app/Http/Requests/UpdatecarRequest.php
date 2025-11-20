<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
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
            'brand' => 'sometimes|required|string|min:2|max:100',
            'model' => 'sometimes|required|string|min:1|max:100',
            'year' => 'sometimes|required|integer|min:1900|max:' . date('Y'),
            'color' => 'sometimes|required|string|min:3|max:50',
            'price' => 'sometimes|required|numeric|min:0|max:1000000',
            'is_available' => 'sometimes|boolean',
            'barcode' => 'nullable|string|min:3|max:50'
        ];
    }
}
