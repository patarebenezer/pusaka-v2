<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePanduanRequest extends FormRequest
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
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'status_publish' => ($this->status_publish) ? true : false
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'jenis_panduan_id' => ['sometimes', 'required', 'integer', 'exists:m_jenis_panduan,id'],
            'kode' => ['sometimes', 'required', 'string'],
            'judul' => ['sometimes', 'required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'pdf_link' => ['sometimes', 'required', 'url'],
            'path_file' => ['nullable', 'file', 'mimes:pdf', 'max:16048'],
            'status_publish' => ['sometimes', 'required', 'boolean'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'jenis_panduan_id' => 'Jenis Panduan',
            'kode' => 'Kode',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'pdf_link' => 'URL File PDF',
            'path_file' => 'File PDF',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
