<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();

        return [
            'name' => ['required', 'string', 'max:255'],

            // Harus @gmail.com. Akun lama (misal @example.com) tetap bisa
            // menyimpan profil selama email tidak diubah.
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
                function ($attribute, $value, $fail) use ($user) {
                    if (
                        $value !== $user->email
                        && !preg_match('/^[a-z0-9._%+\-]+@gmail\.com$/', $value)
                    ) {
                        $fail('Email harus menggunakan @gmail.com.');
                    }
                },
            ],

            // Harus diawali 08, total 12-13 digit.
            // Nomor lama yang tidak diubah tetap diterima.
            'phone' => [
                'required',
                'string',
                Rule::unique(User::class, 'phone')->ignore($user->id),
                function ($attribute, $value, $fail) use ($user) {
                    if (
                        $value !== $user->phone
                        && !preg_match('/^08[0-9]{10,11}$/', $value)
                    ) {
                        $fail('Nomor HP harus diawali 08 dan terdiri dari 12-13 digit angka.');
                    }
                },
            ],

            'address'   => ['nullable', 'string', 'max:500'],
            'latitude'  => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama wajib diisi.',
            'name.max'       => 'Nama maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar.',

            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.unique'   => 'Nomor HP sudah terdaftar.',

            'address.max'    => 'Alamat maksimal 500 karakter.',
            'latitude.numeric'  => 'Latitude harus berupa angka.',
            'latitude.between'  => 'Latitude harus antara -90 sampai 90.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus antara -180 sampai 180.',
        ];
    }
}