<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class StoreBantuanRequest extends FormRequest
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
            'type' => ['required', 'in:pendidikan,keagamaan'],
            'tahun' => ['required', 'digits:4'],
            'penyelenggara' => ['required', 'string'],
            'pendis' => [Rule::requiredIf(function () {
                return $this->input('agama_id') == 1 && $this->input('type') == 'pendidikan';
            }), 'in:PAI,MADRASAH,PTKI,PD-PONTREN'],
            'nama_bantuan' => ['required', 'string'],
            'jenis' => ['required', 'string'],
            'target_penerima_bantuan' => ['nullable', 'string'],
            'tanggal_pembukaan' => ['required', 'date:Y-m-d'],
            'tanggal_penutupan' => ['required', 'date:Y-m-d'],
            'thumbnail' => ['nullable', 'url'],
            'kuota_penerima' => ['nullable', 'numeric'],
            'registration_url' => ['nullable', 'url'],
            'file_url' => ['nullable', 'url'],
            'deskripsi' => ['nullable', 'string'],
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

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->wantsJson() || $this->ajax()) {
            throw new HttpResponseException(response()->json([
                'status' => false,
                'message' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        parent::failedValidation($validator);
    }
}
