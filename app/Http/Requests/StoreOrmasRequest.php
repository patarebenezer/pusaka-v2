<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrmasRequest extends FormRequest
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
            'jenis_ormas_id' => ['required', 'integer', 'exists:m_jenis_ormas,id'],
            'provinsi_id' => ['required', 'integer', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['required', 'integer', 'exists:m_kabupaten,id'],
            'nama_ormas' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'kode_pos' => ['required', 'digits:5'],
            'telepon' => ['required', 'numeric'],
            'fax' => ['required', 'numeric'],
            'email' => ['required', 'email', Rule::unique('m_ormas', 'email')],
            'latitude' => ['required'],
            'longitude' => ['required'],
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
            'jenis_ormas_id' => 'Jenis Ormas',
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kabupaten',
            'nama_ormas' => 'Nama',
            'alamat' => 'Alamat',
            'kode_pos' => 'Kode Pos',
            'telepon' => 'Telepon',
            'fax' => 'Fax',
            'email' => 'Email',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'status_publish' => 'Status Publikasi'
        ];
    }
}
