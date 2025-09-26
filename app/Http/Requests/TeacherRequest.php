<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class TeacherRequest extends FormRequest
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
            'phone' => ['required', 'string', 'max:20'],
            'course_id' => ['required', 'exists:courses,id'],
            'adress' => ['nullable', 'string', 'max:500'],
            'level_edu' => ['nullable', 'string', 'max:255'],
            'positsion' => ['nullable', 'string', 'max:255'],
        ];

        if ($this->isMethod('post')) {
            // For creating new teacher
            $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:teachers'];
            $rules['password'] = ['required', 'confirmed', Rules\Password::defaults()];
        } else {
            // For updating teacher
            $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:teachers,email,' . $this->route('teacher')];
            if ($this->filled('password')) {
                $rules['password'] = ['required', 'confirmed', Rules\Password::defaults()];
            }
        }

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
            'name.required' => 'O\'qituvchi ismi majburiy.',
            'email.required' => 'Email manzil majburiy.',
            'email.email' => 'Email manzil to\'g\'ri formatda bo\'lishi kerak.',
            'email.unique' => 'Bu email manzil allaqachon ishlatilgan.',
            'password.required' => 'Parol majburiy.',
            'password.confirmed' => 'Parol tasdiqlash mos kelmadi.',
            'phone.required' => 'Telefon raqam majburiy.',
            'course_id.required' => 'Kurs tanlash majburiy.',
            'course_id.exists' => 'Tanlangan kurs mavjud emas.',
            'img.image' => 'Fayl rasm bo\'lishi kerak.',
            'img.mimes' => 'Rasm formati jpeg, png, jpg yoki gif bo\'lishi kerak.',
            'img.max' => 'Rasm hajmi 2MB dan oshmasligi kerak.',
        ];
    }
}
