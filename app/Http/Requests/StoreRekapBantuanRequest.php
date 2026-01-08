<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;

class StoreRekapBantuanRequest extends FormRequest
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
            'status_publish' => ($this->status_publish) ? true : false,
            'bantuan_id' => $this->bantuan_id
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
            'bantuan_id' => ['required', 'numeric', 'exists:m_bantuan,id'],
            'provinsi_id' => ['required', 'numeric', 'exists:m_provinsi,id'],
            'kabupaten_id' => ['required', 'numeric', 'exists:m_kabupaten,id'],
            'id_lembaga' => ['nullable', 'numeric'],
            'nama_lembaga' => ['required', 'string'],
            'tlp_lembaga' => ['nullable', 'numeric'],
            'email' => ['nullable', 'email'],
            'alamat' => ['required', 'string'],
            'jumlah' => ['required', 'numeric'],
            'tahun_anggaran' => ['required', 'digits:4'],
            'thumbnail' => ['nullable', 'url'],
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
            'bantuan_id' => 'ID Bantuan',
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kabupaten',
            'id_lembaga' => 'ID Lembaga',
            'nama_lembaga' => 'Nama lembaga',
            'tlp_lembaga' => 'Nomor telepon lembaga',
            'email' => 'Email lembaga',
            'alamat' => 'Alamat lembaga',
            'jumlah' => 'Jumlah',
            'tahun_anggaran' => 'Tahun',
            'thumbnail' => 'URL Thumbnail',
            'status_publish' => 'Status publikasi',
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
