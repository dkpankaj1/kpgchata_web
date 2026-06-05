<?php

namespace App\Http\Requests;

use App\Utilities\AppHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreImageSliderRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        AppHelper::checkPermission('image_slider_create');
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
            'caption'   => ["nullable", "string"],
            'publish'   => ["nullable"],
            'images'    => ["required", "image", "mimes:jpeg,png,jpg,gif", "max:2048"]
        ];
    }
}
