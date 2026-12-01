<?php

namespace App\Http\Requests\Diary;

use Illuminate\Foundation\Http\FormRequest;

class SearchFoodsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'q' => is_string($this->q)
                ? trim($this->q)
                : $this->q,
        ]);
    }

    public function rules(): array
    {
        return [
            'q' => [
                'required',
                'string',
                'min:1',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'q.required' => 'Введите название продукта.',
            'q.string' => 'Поисковый запрос должен быть текстом.',
            'q.min' => 'Введите название продукта.',
            'q.max' => 'Поисковый запрос слишком длинный.',
        ];
    }
}
