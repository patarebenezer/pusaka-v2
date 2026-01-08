<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoaRequest extends FormRequest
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
            'jenis_doa_id' => ['sometimes', 'required', 'integer', 'exists:m_jenis_doa,id'],
            'judul' => ['sometimes', 'required', 'string'],
            'konten' => ['sometimes', 'required', 'string'],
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
            'jenis_doa_id' => 'Jenis Doa',
            'judul' => 'Judul',
            'konten' => 'Konten',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
