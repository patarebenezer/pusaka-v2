<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTokohAgamaRequest extends FormRequest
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
            'jenis_tokoh_agama_id' => ['required', 'integer', 'exists:m_jenis_tokoh_agama,id'],
            'provinsi_id' => ['required', 'integer', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['required', 'integer', 'exists:m_kabupaten,id'],
            'nik' => ['required', 'digits:16'],
            'nama' => ['required', 'string'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['required', 'date:Y-m-d'],
            'alamat' => ['required', 'string'],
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
