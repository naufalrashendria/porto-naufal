<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\RedirectTo;
use Illuminate\Foundation\Http\FormRequest;

#[RedirectTo('/#comment-form')]
class StoreCommentRequest extends FormRequest
{
    /**
     * The photo is shrunk to 96 x 96 in the browser (app.js) and stored in the comment's row, so it must arrive small.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'comment_name' => ['required', 'string', 'max:60'],
            'comment' => ['required', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:40', 'dimensions:max_width=256,max_height=256'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'comment_name.required' => 'Nama belum diisi.',
            'comment.required' => 'Komentar belum diisi.',
            'photo.*' => 'Foto tidak bisa dipakai. Coba foto JPG, PNG, atau WebP lain.',
            'max' => 'Terlalu panjang, maksimal :max karakter.',
        ];
    }
}
