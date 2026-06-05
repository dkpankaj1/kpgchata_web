<?php

namespace App\Http\Requests;

use App\Utilities\AppHelper;
use Illuminate\Foundation\Http\FormRequest;

class RestoreImageSliderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        AppHelper::checkPermission('image_slider_restore');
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
            'delete_id' => 'required|integer'
        ];
    }
}
