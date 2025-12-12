<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // يسمح فقط للأدمن بعمل Create / Update
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $userId = $this->user ? $this->user->id : null;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId,
            'password' => $this->isMethod('post') ? 'required|string|min:6|confirmed' : 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,user',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صالح',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور قصيرة جدًا',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق',
            'role.required' => 'حدد نوع المستخدم',
            'status.required' => 'حدد حالة المستخدم',
        ];
    }
}
