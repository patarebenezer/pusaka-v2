<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTempatIbadahRequest extends FormRequest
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
            'jenis_tempat_ibadah_id' => ['sometimes', 'required', 'integer', 'exists:m_jenis_tempat_ibadah,id'],
            'provinsi_id' => ['sometimes', 'required', 'integer', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['sometimes', 'required', 'integer', 'exists:m_kabupaten,id'],
            'nama_tempat_ibadah' => ['sometimes', 'required', 'string'],
            'alamat' => ['sometimes', 'required', 'string'],
            'kode_pos' => ['nullable', 'digits:5'],
            'telepon' => ['nullable', 'numeric'],
            'fax' => ['nullable', 'numeric'],
            'email' => ['nullable', 'email', Rule::unique('m_tempat_ibadah', 'email')->ignore(auth()->id(), 'user_id')],
            'latitude' => ['nullable', 'numeric'],
            'longtitude' => ['nullable', 'numeric'],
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
            'longtitude' => 'Longtitude',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
