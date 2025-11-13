<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FormValidateRequest extends FormRequest
{ 
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom'=>'required|min:3|max:20',
            'prenom' => 'required|min:3|max:20',
            'classe' => 'required',
        ];
    }

    public function messages(){
        return [
            'nom.required' => 'Le nom est requis.',
            'nom.min' => 'Le nom doit contenir plus de 3 lettres.',
            'prenom.required' => 'Le prenom est requis.',
            'prenom.min' => 'Le prenom doit contenir plus de 3 lettres.',
            'classe.required' => 'Veuillez selectionner une classe.', 
        ];
    }
}
