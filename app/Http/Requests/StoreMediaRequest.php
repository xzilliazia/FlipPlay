<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('media')->where(fn ($query) => $query->where('type', $this->input('type'))),
            ],
            'type' => ['required', 'string', Rule::in(['Anime', 'Manga', 'Drama', 'Light Novel'])],
            'year' => ['required', 'integer', 'between:1900,2100'],
            'score' => ['required', 'numeric', 'between:0,10'],
            'aura' => ['required', 'string', Rule::in(['high-energy', 'melancholy', 'binge-mode'])],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'string', 'max:2048'],
            'genres' => ['sometimes', 'array'],
            'genres.*' => ['string', 'max:80'],
            'author' => ['nullable', 'string', 'max:255'],
        ];
    }
}
