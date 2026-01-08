<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PemberianRohaniawanRequest extends FormRequest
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
            'lembaga_sponsor' => 'required|string',
            'nama_rohaniwan' => 'nullable|string',
            'warga_negara' => 'nullable|string',
            'passport' => 'nullable|string',
            'no_kitas_visa' => 'nullable|string',
            'perihal_surat' => 'nullable|string',
            'no_tgl_surat' => 'nullable|string',
            'jabatan' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ];
    }
}