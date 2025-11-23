<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'plant_type_id' => ['required', 'exists:plant_types,id'],
            'protection_products' => ['nullable', 'array'],
            'protection_products.*' => ['exists:plant_protection_products,id'],
        ];
    }
}
