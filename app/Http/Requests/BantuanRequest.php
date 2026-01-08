<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BantuanRequest extends FormRequest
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
            'penyelengara' => 'required|string',
            'jenis' => 'required|string',
            'nama_bantuan' => 'required|string',
            'target_penerima_bantuan' => 'required|string',
            'tanggal_pembukaan' => 'required',
            'tanggal_penutupan' => 'required',
            'kuota_penerima' => 'required',
            'link_pendaftaran' => 'required',
            'cakupan' => 'required'
        ];
    }
}
