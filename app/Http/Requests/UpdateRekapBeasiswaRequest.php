<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRekapBeasiswaRequest extends FormRequest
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
            'provinsi_id' => ['required', 'numeric', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['required', 'numeric', 'exists:m_kabupaten,id'],
            'nik' => ['nullable', 'digits:16'],
            'nama' => ['required', 'string'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_telp' => ['nullable', 'numeric'],
            'asal_sekolah' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'jumlah' => ['required', 'numeric'],
            'tahun' => ['required', 'digits:4'],
            'thumbnail' => ['nullable', 'url'],
            'status_publish' => ['required', 'boolean']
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
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kabupaten',
            'nik' => 'NIK',
            'nama' => 'Nama',
            'jenis_kelamin' => 'Jenis Kelamin',
            'no_telp' => 'Nomor Telepon',
            'asal_sekolah' => 'Asal Sekolah',
            'alamat' => 'Alamat',
            'jumlah' => 'Jumlah',
            'tahun' => 'Tahun',
            'thumbnail' => 'URL Thumbnail',
            'status_publish' => 'Status Publikasi'
        ];
    }
}
