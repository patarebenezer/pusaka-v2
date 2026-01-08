<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PanduanRequest extends FormRequest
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
            'jenis_panduan_id' => 'required|integer',
            'kode' => 'required|string',
            'judul' => 'required|string',
            'deskripsi' => 'nullable|string',
            'pdf_link' => 'required|string',
            'path_file' => 'nullable|mimes:pdf|max:16048',
            'status_publish' => 'required|integer',
        ];
    }
}