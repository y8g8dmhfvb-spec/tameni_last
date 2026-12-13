<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website_name'=>'required|string|max:255',
            'description'=>'required|string|max:1000',
            'footer_desc'=>'required|string|max:1000',
            'seo_title'=>'required|string|max:255',
            'seo_desc'=>'required|string|max:500',
            'logo'=>'sometimes|image|mimes:png,jpg,jpeg,gif|max:2048'
        ];
    }
}
