<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuPublikMobileRequest extends FormRequest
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
            'link' => ($this->parent_id) ? null : $this->link,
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
            'kategori_layanan_id' => ['sometimes', 'required', 'numeric', 'exists:kategori_layanans,id'],
            'parent_id' => ['nullable', 'numeric'],
            'title' => ['sometimes', 'required', 'string', Rule::unique('m_menu_publik_mobile', 'title')->ignore($this->id, 'id')],
            'link' => [Rule::requiredIf(!request('parent_id')), 'nullable', 'url'],
            'icon' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            'kategori_layanan_id' => 'ID Kategori Layanan',
            'parent_id' => 'Menu Induk',
            'title' => 'Judul',
            'link' => 'Link',
            'icon' => 'Ikon',
            'status_publish' => 'Status Publikasi',
        ];
    }
}
