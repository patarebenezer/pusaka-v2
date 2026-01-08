<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBantuanRequest extends FormRequest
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
            'satker_id' => Rule::requiredIf(auth()->user()->level == 'admin'),
            'agama_id' => ['nullable', 'numeric', 'exists:m_agama,id'],
            'type' => ['sometimes', 'required', 'in:pendidikan,keagamaan'],
            'tahun' => ['sometimes', 'required', 'digits:4'],
            'penyelenggara' => ['sometimes', 'required', 'string'],
            'pendis' => [Rule::requiredIf(function () {
                return $this->input('agama_id') == 1 && $this->input('type') == 'pendidikan';
            }), 'in:PAI,MADRASAH,PTKI,PD-PONTREN'],
            'nama_bantuan' => ['sometimes', 'required', 'string'],
            'jenis' => ['sometimes', 'required', 'string'],
            'target_penerima_bantuan' => ['nullable', 'string'],
            'tanggal_pembukaan' => ['sometimes', 'required', 'date:Y-m-d'],
            'tanggal_penutupan' => ['sometimes', 'required', 'date:Y-m-d'],
            'kuota_penerima' => ['nullable', 'numeric'],
            'thumbnail' => ['nullable', 'url'],
            'registration_url' => ['nullable', 'url'],
            'file_url' => ['nullable', 'url'],
            'deskripsi' => ['nullable', 'string'],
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
            'satker_id' => 'Satuan Kerja',
            'agama_id' => 'Agama',
            'type' => 'Tipe Bantuan',
            'tahun' => 'Tahun',
            'penyelenggara' => 'Penyelenggara',
            'pendis' => 'Eselon Pendis',
            'nama_bantuan' => 'Nama Bantuan',
            'jenis' => 'Jenis Bantuan',
            'target_penerima_bantuan' => 'Target Penerima Bantuan',
            'tanggal_pembukaan' => 'Tanggal Pembukaan',
            'tanggal_penutupan' => 'Tanggal Penutupan',
            'thumbnail' => 'URL Thumbnail',
            'kuota_penerima' => 'Kuota penerima',
            'registration_url' => 'URL Pendaftaran',
            'file_url' => 'URL File Petunjuk Teknis',
            'deskripsi' => 'Deskripsi',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
