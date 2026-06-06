<?php

namespace App\Http\Requests;

use App\Utilities\AppHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        AppHelper::checkPermission('testimonial_create');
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
            'name'      => ['required', 'string'],
            'msg'       => ['required', 'string'],
            'rating'    => ['required'],
            'avatar'    => ['required', "image", "mimes:jpeg,png,jpg,gif", "max:2048"]
        ];
    }
}
