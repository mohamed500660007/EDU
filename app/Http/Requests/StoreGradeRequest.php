<?php
namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

    // return [];
        return [
            'name'        => 'required|string|max:255|unique:grades,name',
            'slug'        => 'required|string|max:255|unique:grades,slug',
            'description' => 'nullable|string|max:1000',
            'is_active'   => 'boolean',
            'stage_id'    => 'required|integer',    
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'      => 'حقل اسم الصف مطلوب.',
            'name.string'        => 'حقل اسم الصف يجب أن يكون نصاً.',
            'name.max'           => 'حقل اسم الصف يجب ألا يزيد عن 255 حرف.',
            'name.unique'        => 'اسم الصف مستخدم بالفعل.',
            'slug.required'      => 'حقل الرمز (Slug) مطلوب.',
            'slug.unique'        => 'الرمز (Slug) مستخدم بالفعل.',

            'description.string' => 'حقل الوصف يجب أن يكون نصاً.',
            'description.max'    => 'حقل الوصف يجب ألا يزيد عن 1000 حرف.',
            'is_active.boolean'  => 'حقل الحالة يجب أن يكون صح أو خطأ.',
        ];
    }
}
