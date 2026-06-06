<?php

namespace App\Http\Requests\Gallery;

use App\Utilities\AppHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateGalleryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        AppHelper::checkPermission('gallery_edit');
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
            'slug' => Str::slug($this->name),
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
            'name'          => 'required|max:255',
            'slug'          => 'unique:galleries,slug,' . $this->route('gallery')->id,
            'description'   => 'required',
        ];
    }
}
