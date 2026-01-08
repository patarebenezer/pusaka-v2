<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UpdateBeasiswaRequest extends FormRequest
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
            'satker_id' => [Rule::requiredIf(auth()->user()->level == 'admin')],
            'pendis' => ['nullable', 'string'],
            'penyelenggara' => ['sometimes', 'required', 'string'],
            'agama_id' => ['nullable', 'numeric', 'exists:m_agama,id'],
            'tahun' => ['sometimes', 'required', 'digits:4'],
            'nama_beasiswa' => ['sometimes', 'required', 'string'],
            'target_penerima_beasiswa' => ['nullable', 'string'],
            'tanggal_pembukaan' => ['sometimes', 'required', 'date:Y-m-d'],
            'tanggal_penutupan' => ['sometimes', 'required', 'date:Y-m-d'],
            'kuota_penerima' => ['nullable', 'numeric'],
            'jenis_beasiswa' => ['sometimes', 'required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'status_publish' => ['sometimes', 'required', 'boolean'],
            'thumbnail' => ['nullable', 'url'],
            'registration_url' => ['nullable', 'url'],
            'file_url' => ['nullable', 'url']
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
            'satker_id' => 'Satuan kerja',
            'penyelenggara' => 'Penyelenggara',
            'agama_id' => 'Agama',
            'tahun' => 'Tahun',
            'nama_beasiswa' => 'Nama beasiswa',
            'target_penerima_beasiswa' => 'Target penerima beasiswa',
            'tanggal_pembukaan' => 'Tanggal pembukaan',
            'tanggal_penutupan' => 'Tanggal penutupan',
            'kuota_penerima' => 'Kuota penerima',
            'jenis_beasiswa' => 'Jenis beasiswa',
            'deskripsi' => 'Deskripsi',
            'status_publish' => 'Status publikasi',
            'thumbnail' => 'URL Thumbnail',
            'registration_url' => 'URL Pendaftaran',
            'file_url' => 'URL File petunjuk teknis'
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
