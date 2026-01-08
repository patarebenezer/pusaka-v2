<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRegisteredRequest extends FormRequest
{
    /**
     * Summary of MAX
     * @var string
     */
    private const MAX = 'max:255';

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->level == 'registered';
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
                'sometimes',
                'nullable',
                'numeric',
                'exists:m_agama,id'
            ],
            'nik' => [
                'sometimes',
                'required',
                'digits:16'
            ],
            'nip' => [
                'nullable',
                Rule::requiredIf($this->is_asn == 1),
                'digits:18'
            ],
            'profesi_id' => [
                'nullable',
                Rule::requiredIf($this->is_asn == 0),
                'numeric',
                'exists:m_profesi,id'
            ],
            'pendidikan_id' => [
                'sometimes',
                'nullable',
                'numeric',
                'exists:m_pendidikan,id'
            ],
            'golongan_id' => [
                'nullable',
                Rule::requiredIf($this->is_asn == 1),
                'numeric',
                'exists:m_golongan,id'
            ],
            'pangkat_id' => [
                'nullable',
                Rule::requiredIf($this->is_asn == 1),
                'numeric',
                'exists:m_pangkat,id'
            ],
            'nama_lengkap' => [
                'sometimes',
                'required',
                'string',
                self::MAX
            ],
            'jenis_kelamin' => [
                'sometimes',
                'required',
                'string',
                'in:Laki-Laki,Perempuan',
                self::MAX
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->where('registered_id', $this->id)
            ],
            'no_hp' => [
                'sometimes',
                'nullable',
                'numeric'
            ],
            'is_asn' => [
                'required',
                'boolean'
            ],
            'tanggal_lahir' => [
                'sometimes',
                'nullable',
                'date:Y-m-d'
            ],
            'tempat_lahir' => [
                'sometimes',
                'nullable',
                'string',
                self::MAX
            ],
            'alamat' => [
                'sometimes',
                'nullable',
                'string',
                self::MAX
            ],
            'disabilitas' => [
                'sometimes',
                'nullable',
                'string',
                self::MAX
            ],
        ];
    }
}
