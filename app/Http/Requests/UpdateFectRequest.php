<?php

namespace App\Http\Requests;

use App\Utilities\AppHelper;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        AppHelper::checkPermission('fect_edit');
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
            'title'     => ['required'],
            'icon'      => ['required'],
            'count'     => ['required', 'integer']
        ];
    }
}
