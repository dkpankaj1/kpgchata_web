<?php

namespace App\Http\Requests\Gallery\Images;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreGalleryImagesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::authorize('gallery_images_create');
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
            'images'    => ["required", "image", "mimes:jpeg,png,jpg,gif", "max:2048"]
        ];
    }
}
