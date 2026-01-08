<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class UpdatePelatihanRequest extends FormRequest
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
            'nama_pelatihan' => ['sometimes', 'required', 'string'],
            'penyelenggara' => ['sometimes', 'required', 'string'],
            'tanggal_mulai_daftar' => ['sometimes', 'required', 'date:Y-m-d'],
            'tanggal_akhir_daftar' => ['sometimes', 'required', 'date:Y-m-d'],
            'tanggal_mulai_pelaksanaan' => ['sometimes', 'required', 'date:Y-m-d'],
            'tanggal_akhir_pelaksanaan' => ['sometimes', 'required', 'date:Y-m-d'],
            'jenis' => ['sometimes', 'required', 'in:DARING,LURING,BLENDED'],
            'target' => ['sometimes', 'required', 'string'],
            'kuota' => ['nullable', 'numeric'],
            'is_publish' => ['sometimes', 'required', 'boolean'],
            'tempat' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'url'],
            'file_url' => ['nullable', 'url'],
            'registration_url' => ['nullable', 'url'],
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
            'nama_pelatihan' => 'Nama pelatihan',
            'penyelenggara' => 'Penyelenggara',
            'tanggal_mulai_daftar' => 'Tanggal mulai daftar',
            'tanggal_akhir_daftar' => 'Tanggal akhir daftar',
            'tanggal_mulai_pelaksanaan' => 'Tanggal mulai pelaksanaan',
            'tanggal_akhir_pelaksanaan' => 'Tanggal akhir pelaksanaan',
            'jenis' => 'Jenis pelatihan',
            'target' => 'Target pelatihan',
            'kuota' => 'Kuota peserta',
            'is_publish' => 'Status publikasi',
            'tempat' => 'Tempat pelatihan',
            'deskripsi' => 'Deskripsi pelatihan',
            'thumbnail' => 'URL Thumbnail',
            'file_url' => 'URL File petunjuk teknis',
            'registration_url' => 'URL Pendaftaran',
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
