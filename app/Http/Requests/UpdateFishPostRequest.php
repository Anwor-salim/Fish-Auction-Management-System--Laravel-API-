<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFishPostRequest extends FormRequest
{
    public function authorize()
    {
        return true; // السماح للجميع
    }

    public function rules()
    {
        return [
            'title' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:1',
            'weight' => 'sometimes|numeric|min:0.1',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ];
    }
}
