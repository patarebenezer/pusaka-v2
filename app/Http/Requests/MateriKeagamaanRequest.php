<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MateriKeagamaanRequest extends FormRequest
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
            'judul' => 'required|string',
            'materi' => 'required',
            'status_publish' => 'required|integer',
            'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
