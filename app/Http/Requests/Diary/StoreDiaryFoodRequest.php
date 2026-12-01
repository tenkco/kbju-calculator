<?php

namespace App\Http\Requests\Diary;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDiaryFoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'food_id' => [
                'required',
                'integer',
                'exists:food,food_id',
            ],

            'grams' => [
                'required',
                'integer',
                'min:1',
                'max:100000',
            ],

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
            'food_id.required' => 'Выберите продукт.',
            'food_id.integer' => 'Некорректный продукт.',
            'food_id.exists' => 'Выбранный продукт не найден.',

            'grams.required' => 'Укажите количество граммов.',
            'grams.integer' => 'Количество граммов должно быть целым числом.',
            'grams.min' => 'Количество граммов должно быть больше нуля.',
            'grams.max' => 'Количество граммов слишком велико.',

            'date.required' => 'Укажите дату.',
            'date.date_format' => 'Некорректная дата.',

            'which_meal.required' => 'Выберите приём пищи.',
            'which_meal.in' => 'Некорректный приём пищи.',
        ];
    }
}
