<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrmasRequest extends FormRequest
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
            'jenis_ormas_id' => 'required|integer',
            'provinsi_id' => 'required|integer',
            'kabupaten_id' => 'required|integer',
            'nama_ormas' => 'required|string',
            'alamat' => 'required|string',
            'kode_pos' => 'required|string',
            'telepon' => 'required|string',
            'fax' => 'required|string',
            'email' => 'required|email',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
            'status_publish' => 'required|integer',
        ];
    }
}
