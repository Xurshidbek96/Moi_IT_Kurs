<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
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
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'duration' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced'],
        ];

        if ($this->hasFile('img')) {
            $rules['img'] = ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Kurs nomi majburiy.',
            'title.required' => 'Kurs sarlavhasi majburiy.',
            'description.required' => 'Kurs tavsifi majburiy.',
            'price.required' => 'Kurs narxi majburiy.',
            'price.numeric' => 'Kurs narxi raqam bo\'lishi kerak.',
            'category_id.required' => 'Kategoriya tanlash majburiy.',
            'category_id.exists' => 'Tanlangan kategoriya mavjud emas.',
            'img.image' => 'Fayl rasm bo\'lishi kerak.',
            'img.mimes' => 'Rasm formati jpeg, png, jpg yoki gif bo\'lishi kerak.',
            'img.max' => 'Rasm hajmi 2MB dan oshmasligi kerak.',
        ];
    }
}