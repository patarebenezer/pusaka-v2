<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrmasRequest extends FormRequest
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
            'jenis_ormas_id' => ['sometimes', 'required', 'integer', 'exists:m_jenis_ormas,id'],
            'provinsi_id' => ['sometimes', 'required', 'integer', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['sometimes', 'required', 'integer', 'exists:m_kabupaten,id'],
            'nama_ormas' => ['sometimes', 'required', 'string'],
            'alamat' => ['sometimes', 'required', 'string'],
            'kode_pos' => ['sometimes', 'required', 'digits:5'],
            'telepon' => ['sometimes', 'required', 'numeric'],
            'fax' => ['sometimes', 'required', 'numeric'],
            'email' => ['sometimes', 'required', 'email', Rule::unique('m_ormas', 'email')->ignore(auth()->id(), 'user_id')],
            'latitude' => ['sometimes', 'required'],
            'longitude' => ['sometimes', 'required'],
            'status_publish' => ['sometimes', 'required', 'boolean']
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
