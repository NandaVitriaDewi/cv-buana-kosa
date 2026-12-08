<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return collect($this->fields())->map(function (array $field): array {
            $presence = ($field['required'] ?? true) ? 'required' : 'nullable';

            return match ($field['type']) {
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'textarea' => [$presence, 'string', 'max:'.($field['max'] ?? 2000), ...($field['rules'] ?? [])],
                default => [$presence, 'string', 'max:'.($field['max'] ?? 255), ...($field['rules'] ?? [])],
            };
        })->all();
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang atau terlalu besar (maksimal :max).',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'email' => 'Format email tidak valid.',
            'regex' => ':attribute hanya boleh berisi angka, spasi, tanda +, -, dan kurung.',
        ];
    }

    public function attributes(): array
    {
        return collect($this->fields())->map(fn (array $field): string => $field['label'])->all();
    }

    private function fields(): array
    {
        return config('site.pages.'.$this->route('page').'.sections.'.$this->route('section').'.fields', []);
    }
}
