<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|min:1|max:25|unique:grades,name->ar,'.$this->id,
            'name_en' => 'required|unique:grades,name->en,'.$this->id,
        ];
    }

    public function messages()
    {
        return [
            'name.required'    => trans('validation.required', ['attribute' => trans('validation.attributes.name')]),
            'name_en.required'=>trans('validation.required', ['attribute' => __('validation.attributes.name_en')]),

            'name.unique'=> __('validation.unique', ['attribute' => __('validation.attributes.name')]),
            'name_en.unique'=>__('validation.unique', ['attribute' => __('validation.attributes.name_en')]),
        ];
    }
}
