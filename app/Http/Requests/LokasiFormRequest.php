<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LokasiFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nama_lokasi' => 'required|string|max:255',
            'aktif'       => 'nullable|in:Y,N',
            'alamat'      => 'nullable|string',
            'kota'        => 'nullable|string|max:100',
            'provinsi'    => 'nullable|string|max:100',
            'kapasitas'   => 'nullable|integer|min:1',
            'deskripsi'   => 'nullable|string',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'nama.required'     => 'Nama lokasi wajib diisi.',
            'alamat.required'   => 'Alamat wajib diisi.',
            'kota.required'     => 'Kota wajib diisi.',
            'provinsi.required' => 'Provinsi wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
            'kapasitas.min'     => 'Kapasitas minimal 1.',
        ];
    }
}
