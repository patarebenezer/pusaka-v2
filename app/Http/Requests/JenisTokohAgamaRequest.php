<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisTokohAgamaRequest extends FormRequest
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
            'agama_id' => [
                'required',
                'integer',
                'exists:m_agama,id'
            ],
            'jenis_tokoh_agama' => [
                'required',
                'string',
            ],
        ];
    }
}
