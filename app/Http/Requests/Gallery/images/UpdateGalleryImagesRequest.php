<?php

namespace App\Http\Requests\Gallery\Images;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateGalleryImagesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::authorize('gallery_images_edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'gallery_id' => 'required|exists:galleries,id',
            'images'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'gallery_id.required' => 'Please select a gallery.',
            'gallery_id.exists'   => 'The selected gallery does not exist.',
            'images.image'        => 'The file must be an image.',
            'images.mimes'        => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'images.max'          => 'The image may not be greater than 2MB.',
        ];
    }
}
