<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // التأكد في الكونترولر من الملكية
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'اختر العميل',
            'client_id.exists' => 'العميل غير موجود',
            'invoice_date.required' => 'تاريخ الفاتورة مطلوب',
            'due_date.required' => 'تاريخ الاستحقاق مطلوب',
            'due_date.after_or_equal' => 'تاريخ الاستحقاق يجب أن يكون بعد أو مساوي لتاريخ الفاتورة',
            'items.required' => 'يجب إضافة عناصر للفاتورة',
            'items.*.description.required' => 'الوصف مطلوب لكل عنصر',
            'items.*.quantity.required' => 'الكمية مطلوبة لكل عنصر',
            'items.*.price.required' => 'السعر مطلوب لكل عنصر',
        ];
    }
}
