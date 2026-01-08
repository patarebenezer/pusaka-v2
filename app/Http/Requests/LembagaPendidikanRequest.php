<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LembagaPendidikanRequest extends FormRequest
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
            'provinsi_id' => 'required|integer',
            'kabupaten_id' => 'nullable|integer',
            'npsn' => 'required|string',
            'jenjang_pendidikan' => 'required|string',
            'nama_lembaga' => 'required|string',
            'alamat' => 'nullable|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'telepon' => 'nullable|string',
            'pimpinan' => 'nullable|string',
            'email' => 'nullable|string',
            'tanggal_sk' => 'nullable|string',
            'status_publish' => 'required|integer',
        ];
    }
}