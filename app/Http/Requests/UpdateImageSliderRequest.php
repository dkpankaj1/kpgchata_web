<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Utilities\AppHelper;

class UpdateImageSliderRequest extends FormRequest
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
            'caption'   => ["nullable", "string"],
            'publish'   => ["nullable"],
            'images'    => ["nullable", "image", "mimes:jpeg,png,jpg,gif", "max:2048"],
        ];
    }
}
