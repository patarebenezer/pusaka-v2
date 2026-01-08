<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DirektoratRequest extends FormRequest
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
            'akun' => 'required|alpha_dash|unique:users,akun,' . $this->user_id,
            'email' => 'required|unique:users,email,' . $this->user_id,
            'nama_direktorat' => 'required|string',
            'ditjen_id' => 'required|integer',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'akun.required' => 'Username is required',
            'akun.unique' => 'The Username has already been taken.',
            'akun.alpha_dash' => 'The Username must only contain letters, numbers, dashes and underscores.'
        ];
    }
}
