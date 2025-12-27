<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize()
    {
        return true; // يمكن إضافة شرط لمن يستطيع تعديل الحالة
    }

    public function rules()
    {
        return [
            'status' => 'required|string|in:pending,accepted,rejected,completed',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'حالة الطلب مطلوبة.',
            'status.in' => 'الحالة يجب أن تكون واحدة من: pending, accepted, rejected, completed.',
        ];
    }
}
