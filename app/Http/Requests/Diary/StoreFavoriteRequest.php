<?php

namespace App\Http\Requests\Diary;

use Illuminate\Foundation\Http\FormRequest;

class StoreFavoriteRequest extends FormRequest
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
        ];
    }

    public function messages(): array
    {
        return [
            'food_id.required' => 'Выберите продукт.',
            'food_id.integer' => 'Некорректный продукт.',
            'food_id.exists' => 'Такого продукта не существует.',
        ];
    }
}
