<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengaduanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'honeypot'  => 'max:0',
            'nama'      => 'required|string|max:100',
            'no_hp'     => 'required|string|max:20',
            'email'     => 'nullable|email',
            'is_anonim' => 'boolean',
            'kategori'  => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(config('desa.kategori_pengaduan', [])))],
            'judul'     => 'required|string|max:200',
            'isi'       => 'required|string',
            'lokasi'    => 'nullable|string|max:200',
            'proyek_id' => 'nullable|exists:proyek,id',
            'foto'      => 'nullable|array|max:3',
            'foto.*'    => 'image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'honeypot.max'      => 'Permintaan ditolak.',
            'nama.required'     => 'Nama wajib diisi.',
            'no_hp.required'    => 'Nomor HP wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'judul.required'    => 'Judul pengaduan wajib diisi.',
            'isi.required'      => 'Isi pengaduan wajib diisi.',
            'foto.max'          => 'Maksimal 3 foto.',
            'foto.*.image'      => 'File harus berupa gambar.',
            'foto.*.mimes'      => 'Format foto harus JPG atau PNG.',
            'foto.*.max'        => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
