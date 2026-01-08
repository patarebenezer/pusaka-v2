<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SinodeRequest extends FormRequest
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
            'nama_sinode' => 'required|string',
            'provinsi_id' => 'integer',
            'kabupaten_id' => 'integer',
            'jumlah_anggota_klasis' => 'nullable|integer',
            'no_pendaftaran' => 'nullable|string',
            'masa_berlaku' => 'nullable|string',
            'akta_notaris' => 'nullable|string',
            'ketua' => 'nullable|string',
            'sekretaris' => 'nullable|string',
            'bendahara' => 'nullable|string',
        ];
    }
}
