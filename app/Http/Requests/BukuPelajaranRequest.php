<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BukuPelajaranRequest extends FormRequest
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
            'agama_id' => 'required|integer',
            'jenjang' => 'required|string',
            'jenis_buku' => 'required|in:Pelajaran,Umum',
            'judul' => 'required|string',
            'status_publish' => 'required|integer',
            'path_buku' => 'nullable|mimes:pdf,docx,doc|max:20240',
            'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:10240',
        ];
    }
}
