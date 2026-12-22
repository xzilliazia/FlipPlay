<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $media = $this->route('media');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media')
                    ->where(fn ($query) => $query->where('type', $this->input('type', $media->type)))
                    ->ignore($media),
            ],
            'type' => ['sometimes', 'required', 'string', Rule::in(['Anime', 'Manga', 'Drama', 'Light Novel'])],
            'year' => ['sometimes', 'required', 'integer', 'between:1900,2100'],
            'score' => ['sometimes', 'required', 'numeric', 'between:0,10'],
            'aura' => ['sometimes', 'required', 'string', Rule::in(['high-energy', 'melancholy', 'binge-mode'])],
            'description' => ['sometimes', 'required', 'string', 'max:5000'],
            'image' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'genres' => ['sometimes', 'array'],
            'genres.*' => ['string', 'max:80'],
            'author' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $media = $this->route('media');

        $validator->after(function (Validator $validator) use ($media): void {
            if (! $this->has('type') || $this->has('title') || $validator->errors()->has('type')) {
                return;
            }

            $duplicateExists = Media::query()
                ->where('title', $media->title)
                ->where('type', $this->input('type'))
                ->whereKeyNot($media->getKey())
                ->exists();

            if ($duplicateExists) {
                $validator->errors()->add('type', 'The selected type would duplicate an existing media title.');
            }
        });
    }
}
