<?php

namespace App\Http\Requests\Diary;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomFoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/\S/u',
            ],

            'calories' => [
                'required',
                'integer',
                'min:0',
            ],

            'proteins' => [
                'required',
                'integer',
                'min:0',
            ],

            'fats' => [
                'required',
                'integer',
                'min:0',
            ],

            'carbohydrates' => [
                'required',
                'integer',
                'min:0',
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
            'name.required' => 'Введите название продукта.',
            'name.max' => 'Название не должно превышать 255 символов.',
            'name.regex' => 'Название не может состоять только из пробелов.',

            'calories.required' => 'Укажите калории.',
            'calories.integer' => 'Калории должны быть целым числом.',
            'calories.min' => 'Калории не могут быть отрицательными.',

            'proteins.required' => 'Укажите белки.',
            'proteins.integer' => 'Белки должны быть целым числом.',
            'proteins.min' => 'Белки не могут быть отрицательными.',

            'fats.required' => 'Укажите жиры.',
            'fats.integer' => 'Жиры должны быть целым числом.',
            'fats.min' => 'Жиры не могут быть отрицательными.',

            'carbohydrates.required' => 'Укажите углеводы.',
            'carbohydrates.integer' => 'Углеводы должны быть целым числом.',
            'carbohydrates.min' => 'Углеводы не могут быть отрицательными.',

            'date.required' => 'Укажите дату.',
            'date.date_format' => 'Некорректная дата.',

            'which_meal.required' => 'Выберите приём пищи.',
            'which_meal.in' => 'Некорректный приём пищи.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->name)) {
            $this->merge([
                'name' => trim($this->name),
            ]);
        }
    }
}
