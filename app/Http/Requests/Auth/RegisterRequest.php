<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'login' => is_string($this->login)
                ? trim($this->login)
                : $this->login,

            'email' => is_string($this->email)
                ? mb_strtolower(trim($this->email))
                : $this->email,
        ]);
    }

    public function rules(): array
    {
        return [
            'login' => [
                'required',
                'string',
                'max:50',
                'regex:/\S/u',
                'unique:user,login',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:user,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/\p{L}/u',
                'regex:/[0-9]/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Введите логин.',
            'login.string' => 'Логин должен быть текстом.',
            'login.max' => 'Логин не должен превышать 50 символов.',
            'login.regex' => 'Логин не может состоять только из пробелов.',
            'login.unique' => 'Этот логин уже занят.',

            'email.required' => 'Введите адрес электронной почты.',
            'email.string' => 'Email должен быть текстом.',
            'email.lowercase' => 'Email должен быть написан строчными буквами.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.max' => 'Email не должен превышать 255 символов.',
            'email.unique' => 'Этот email уже зарегистрирован.',

            'password.required' => 'Введите пароль.',
            'password.string' => 'Пароль должен быть текстом.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.regex' => 'Пароль должен содержать хотя бы одну букву и одну цифру.',
        ];
    }
}
