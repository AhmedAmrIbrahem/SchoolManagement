<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'name_section'=>'required',
            'name_section_en'=>'required',
            'grade_id'=>'required',
            'Class_id'=>'required',
        ];
    }

    public function messages()
    {
        return [
            'name_section.required'=>trans('validation.required', ['attribute' => trans('validation.attributes.name_section')]),
            'name_section_en.required'=>__('validation.required',['attribute' => __('validation.attributes.name_section_en')]),
            'grade_id.required' => trans('validation.required', ['attribute' => __('validation.attributes.grade_id')]),
            'Class_id.required'=>trans('validation.required', ['attribute' => __('validation.attributes.Class_id')]),
            ];
    }
}
