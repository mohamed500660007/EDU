<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStageRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:stages,name',
            'slug' => 'required|string|max:255|unique:stages,slug',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'حقل اسم المرحلة مطلوب.',
            'name.string' => 'حقل اسم المرحلة يجب أن يكون نصاً.',
            'name.max' => 'حقل اسم المرحلة يجب ألا يزيد عن 255 حرف.',
            'name.unique' => 'اسم المرحلة مستخدم بالفعل.',
            'slug.required' => 'حقل الرمز (Slug) مطلوب.',
            'slug.unique' => 'الرمز (Slug) مستخدم بالفعل.',
            'description.string' => 'حقل الوصف يجب أن يكون نصاً.',
            'description.max' => 'حقل الوصف يجب ألا يزيد عن 1000 حرف.',
            'is_active.boolean' => 'حقل الحالة يجب أن يكون صح أو خطأ.',
        ];
    }
}
