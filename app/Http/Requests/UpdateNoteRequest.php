<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'title'=>['required','string','min:3','max:255',Rule::unique('notes','title')->ignore($this->route('note'))],
            'content'=>'required|min:10|string'
        ];
    }
}
