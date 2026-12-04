<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'isbn'        => [
                'required', 'string', 'max:20',
                Rule::unique('books', 'isbn')->ignore($this->route('book')),
            ],
            'title'       => ['required', 'string', 'max:200'],
            'author'      => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'exists:categories,id'],
            'year'        => ['required', 'integer', 'between:1900,' . date('Y')],
            'copies'      => ['required', 'integer', 'min:0', 'max:999'],
            'shelf'       => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'isbn.required'        => 'Enter the ISBN.',
            'isbn.unique'          => 'This ISBN is already in the library.',
            'title.required'       => 'Enter the book title.',
            'author.required'      => 'Enter the author name.',
            'category_id.required' => 'Choose a category.',
            'year.required'        => 'Enter the publication year.',
            'year.between'         => 'Year must be between 1900 and ' . date('Y') . '.',
            'copies.required'      => 'Enter how many copies you have.',
            'copies.min'           => 'Copies cannot be negative.',
        ];
    }
}
