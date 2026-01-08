<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BeritaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'kategori_berita_id' => 'required|integer',
            'judul' => 'required|string',
            'deskripsi_pendek' => 'required|string',
            'deskripsi_pendek' => 'required|string',
            'konten' => 'required|string',
            'path_gambar' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:pending,publish,unpublish',
            'penulis' => 'required|string',
            'user_id' => 'required|integer',
            'tanggal_publish' => 'required',
            'agama_id' => 'required|integer'
        ];
    }
}
