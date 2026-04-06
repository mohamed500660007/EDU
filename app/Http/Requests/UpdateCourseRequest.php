<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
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
            'stage_id' => 'required|exists:stages,id',
            'grade_id' => 'required|exists:grades,id',
            'subject_id' => 'required|exists:subjects,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:basic,revision,intensive',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'stage_id.required' => 'حقل المرحلة الدراسية مطلوب.',
            'stage_id.exists' => 'المرحلة الدراسية المختارة غير موجودة.',
            'grade_id.required' => 'حقل الصف الدراسي مطلوب.',
            'grade_id.exists' => 'الصف الدراسي المختار غير موجود.',
            'subject_id.required' => 'حقل المادة الدراسية مطلوب.',
            'subject_id.exists' => 'المادة الدراسية المختارة غير موجودة.',
            'name.required' => 'حقل اسم الدورة مطلوب.',
            'name.string' => 'حقل اسم الدورة يجب أن يكون نصاً.',
            'name.max' => 'حقل اسم الدورة يجب ألا يزيد عن 255 حرف.',
            'type.required' => 'حقل نوع الدورة مطلوب.',
            'type.in' => 'نوع الدورة يجب أن يكون أحد الخيارات التالية: شرح أساسي، مراجعة نهائية، مكثف.',
            'price.required' => 'حقل السعر مطلوب.',
            'price.numeric' => 'حقل السعر يجب أن يكون رقماً.',
            'price.min' => 'حقل السعر يجب أن يكون 0 أو أكثر.',
            'duration_days.required' => 'حقل المدة مطلوب.',
            'duration_days.integer' => 'حقل المدة يجب أن يكون رقماً صحيحاً.',
            'duration_days.min' => 'حقل المدة يجب أن يكون 1 يوم على الأقل.',
            'description.string' => 'حقل الوصف يجب أن يكون نصاً.',
            'thumbnail.image' => 'حقل الصورة يجب أن يكون صورة.',
            'thumbnail.max' => 'حجم الصورة يجب ألا يزيد عن 2 ميجابايت.',
        ];
    }
}
