<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true; // يمكن تعديلها للتحقق من صلاحيات المستخدم
    }

    public function rules()
    {
        return [
            'fish_post_id' => 'required|exists:fish_posts,id',
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'fish_post_id.required' => 'يجب اختيار إعلان صحيح.',
            'fish_post_id.exists' => 'الإعلان المحدد غير موجود.',
            'quantity.required' => 'يجب تحديد الكمية.',
            'quantity.integer' => 'الكمية يجب أن تكون رقم.',
            'quantity.min' => 'الكمية لا يمكن أن تكون أقل من 1.',
        ];
    }
}
