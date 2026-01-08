<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTempatIbadahRequest extends FormRequest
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
            'jenis_tempat_ibadah_id' => ['required', 'integer', 'exists:m_jenis_tempat_ibadah,id'],
            'provinsi_id' => ['required', 'integer', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['required', 'integer', 'exists:m_kabupaten,id'],
            'nama_tempat_ibadah' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'kode_pos' => ['nullable', 'digits:5'],
            'telepon' => ['nullable', 'numeric'],
            'fax' => ['nullable', 'numeric'],
            'email' => ['nullable', 'email', Rule::unique('m_tempat_ibadah', 'email')],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'status_publish' => ['required', 'boolean'],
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
            'jenis_tempat_ibadah_id' => 'Jenis Tempat Ibadah',
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kabupaten',
            'nama_tempat_ibadah' => 'Nama',
            'alamat' => 'Alamat',
            'kode_pos' => 'Kode Pos',
            'telepon' => 'Telepon',
            'fax' => 'Fax',
            'email' => 'Email',
            'latitude' => 'Latitude',
            'longitude' => 'Longtitude',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
