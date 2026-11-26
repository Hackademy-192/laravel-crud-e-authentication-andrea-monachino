<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string', 'min:20'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'img' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Inserisci il titolo dell\'articolo',
            'title.max' => 'Il titolo può contenere al massimo 255 caratteri',
            'category.required' => 'Inserisci la categoria',
            'category.max' => 'La categoria può contenere al massimo 100 caratteri',
            'content.required' => 'Scrivi il contenuto dell\'articolo',
            'content.min' => 'Il contenuto deve contenere almeno 20 caratteri',
            'tags.*.exists' => 'Uno dei tag selezionati non esiste',
            'img.image' => 'Il file deve essere un\'immagine',
            'img.max' => 'L\'immagine può pesare al massimo 2 MB',
        ];
    }
}
