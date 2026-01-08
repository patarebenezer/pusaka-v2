<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOauthRequest extends FormRequest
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
            'email' => ['required', 'email'],
            'fullname' => ['required', 'string'],
            'id_number' => ['nullable', 'digits:16'],
            'phone_number' => ['nullable', 'numeric'],
            'uuid' => ['required', 'uuid'],
            'access_token' => ['required', 'string'],
            'expires_in' => ['required', 'numeric'],
            'refresh_token' => ['required', 'string']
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
            'email' => 'Email',
            'fullname' => 'Nama Lengkap',
            'id_number' => 'ID Number / NIK',
            'phone_number' => 'Nomor Telepon',
            'uuid' => 'UUID',
            'access_token' => 'Access Token',
            'expires_in' => 'Expires In',
            'refresh_token' => 'Refresh Token'
        ];
    }

}
