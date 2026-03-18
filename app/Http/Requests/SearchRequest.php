<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'The text parameter is required to search.',
            'text.min'      => 'The text parameter needs at least two characters.',
            'text.max'      => 'The text parameter needs a maximum of 100 characters.',
        ];
    }
}
