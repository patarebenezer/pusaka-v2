<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LembagaBuddhaRequest extends FormRequest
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
            'provinsi_id' => 'required|integer',
            'kabupaten_id' => 'required|integer',
            'no_registrasi' => 'required|string',
            'nama_lembaga' => 'required|string',
            'ketua' => 'required|string',
            'tahun_berdiri' => 'required|integer',
            'bulan' => 'required|integer',
            'tahun' => 'required|integer',
            'tgl_penerbitan' => 'required|date',
            'alamat' => 'nullable|string',
            'status' => 'required|string',
            'status_badan_hukum' => 'required|string',
        ];
    }
}
