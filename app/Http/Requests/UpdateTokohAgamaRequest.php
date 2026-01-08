<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTokohAgamaRequest extends FormRequest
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
            'jenis_tokoh_agama_id' => ['sometimes', 'required', 'integer', 'exists:m_jenis_tokoh_agama,id'],
            'provinsi_id' => ['sometimes', 'required', 'integer', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['sometimes', 'required', 'integer', 'exists:m_kabupaten,id'],
            'nik' => ['sometimes', 'required', 'digits:16'],
            'nama' => ['sometimes', 'required', 'string'],
            'jenis_kelamin' => ['sometimes', 'required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['sometimes', 'required', 'date:Y-m-d'],
            'alamat' => ['sometimes', 'required', 'string'],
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
            'jenis_tokoh_agama_id' => 'Jenis Tokoh Agama',
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kabupaten',
            'nik' => 'NIK',
            'nama' => 'Nama',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tanggal_lahir' => 'Tanggal Lahir',
            'alamat' => 'Alamat',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
