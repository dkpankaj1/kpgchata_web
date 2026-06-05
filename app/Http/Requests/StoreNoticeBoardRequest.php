<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class StoreNoticeBoardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
       abort_if(Gate::denies('notice_board_create'),Response::HTTP_FORBIDDEN,'403 forbidden');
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
           'slug' => Str::slug($this->title),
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
            "title"     => "required|max:255",
            "slug"      => "unique:notice_boards,slug",
            "body"      => "required",
            "publish"   => "nullable",
            "pdf"       =>"nullable|mimes:pdf|max:10000"
        ];
    }
}
