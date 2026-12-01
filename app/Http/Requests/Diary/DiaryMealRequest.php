<?php

namespace App\Http\Requests\Diary;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiaryMealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'date' => $this->query('date', now()->toDateString()),
            'which_meal' => $this->query('which_meal', 'завтрак'),
        ]);
    }

    public function rules(): array
    {
        return [
            'date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'which_meal' => [
                'required',
                'string',
                Rule::in(['завтрак', 'обед', 'ужин']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Укажите дату.',
            'date.date_format' => 'Некорректная дата.',

            'which_meal.required' => 'Выберите приём пищи.',
            'which_meal.in' => 'Выбран некорректный приём пищи.',
        ];
    }
}
