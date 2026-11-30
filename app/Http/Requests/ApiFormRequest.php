<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
abstract  class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function messages(): array{
        return [
            'required'=>'El campo :attribute es obligatorio.',
            'string'=>'El campo :attribute debe ser texto.',
            'integer'=>'El campo :attribute debe ser un numero entero.',
            'numeric'=> 'El campo :attribute debe ser numerico.',
            'boolean'=>'El campo :attribute debe ser true o false',
            'url' => 'El campo :attribute debe ser una URL válida.',
            'exists'=> 'El :attribute seleccionado no existe.',
            'min'=> 'El campo :attribute debe ser al menos :min.',
            'max'=> 'El campo :attribute no debe exceder :max.',
            'email' => 'El campo :attribute debe ser un correo válido.',
            'unique' => 'El :attribute ya está registrado.',
            'confirmed' => 'La confirmación de :attribute no coincide.',

        ];

    }
    protected function failedValidation(Validator $validator): void{
        throw new HttpResponseException(
            response()->json([
                'status'=> 'error',
                'message'=> 'Datos invalidos',
                'errors'=> $validator->errors(),

            ], 400)
        );

    }
}
