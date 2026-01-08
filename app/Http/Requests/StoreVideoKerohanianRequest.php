<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVideoKerohanianRequest extends FormRequest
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
            'agama_id' => ['required', 'integer', 'exists:m_agama,id'],
            'judul' => ['required', 'string'],
            'video_url' => ['required', 'url'],
            'status_publish' => ['required', 'boolean'],
            'path_thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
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
            'agama_id' => 'Agama',
            'judul' => 'Judul',
            'video_url' => 'URL Video',
            'status_publish' => 'Status Publikasi',
            'path_thumbnail' => 'Thumbnail',
        ];
    }
}
