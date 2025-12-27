<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFishPostRequest extends FormRequest
{
    public function authorize()
    {
        return true; // السماح للجميع
    }

   public function rules()
{
    return [
        'title' => 'required|string|max:255',
        'price' => 'required|numeric|min:1',
        'weight' => 'required|numeric|min:0.1',
        'description' => 'nullable|string',
        'image' => 'nullable|string',
        'type' => 'required|string|in:fish,shrimp,other', // مثال
    ];
}

}
