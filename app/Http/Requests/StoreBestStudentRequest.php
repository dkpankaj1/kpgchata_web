<?php

namespace App\Http\Requests;

use App\Utilities\AppHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreBestStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        AppHelper::checkPermission('best_student_create');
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
            'name'                  =>['required','string'],
            'class'                 => ['required','string'],
            'description'           => ['required','string'],
            'academy_session_id'    => ['required','exists:academy_sessions,id'],
            'publish'               => ['nullable'],
            'avatar'                => ["required", "image", "mimes:jpeg,png,jpg", "max:2048"]
        ];
    }
}
