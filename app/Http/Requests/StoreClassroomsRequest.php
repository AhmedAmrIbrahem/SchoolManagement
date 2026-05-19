<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassroomsRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'List_Classes.*.name_classroom'    => 'required',
            'List_Classes.*.name_classroom_en' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'List_Classes.*.name_classroom.required'    => trans('validation.required', ['attribute' => __('validation.attributes.name_classroom')]),
            'List_Classes.*.name_classroom_en.required' => __('validation.required', ['attribute' => __('validation.attributes.name_classroom_en')]),
        ];
    }
}
