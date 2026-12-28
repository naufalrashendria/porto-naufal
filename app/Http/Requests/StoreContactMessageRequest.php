<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\RedirectTo;
use Illuminate\Foundation\Http\FormRequest;

#[RedirectTo('/#contact')]
class StoreContactMessageRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama belum diisi.',
            'email.required' => 'Email belum diisi.',
            'email.email' => 'Alamat email tidak valid.',
            'message.required' => 'Pesan belum diisi.',
            'max' => 'Terlalu panjang, maksimal :max karakter.',
        ];
    }
}
