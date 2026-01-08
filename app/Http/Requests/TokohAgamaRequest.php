<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TokohAgamaRequest extends FormRequest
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
            'jenis_tokoh_agama_id' => 'required|integer',
            'provinsi_id' => 'required|integer',
            'kabupaten_id' => 'required|integer',
            'nik' => 'required|string',
            'nama' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'status_publish' => 'required|integer',
        ];
    }
}
