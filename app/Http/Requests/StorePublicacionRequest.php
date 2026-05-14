<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublicacionRequest extends FormRequest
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
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'tipo' => ['required', 'in:imagen,pdf,video,otro'],
            'archivo' => [
                'required',
                'file',
                'max:10240', // 10MB max
                'mimes:jpg,jpeg,png,webp,pdf,mp4,mov,avi'
            ],
            'estado' => ['required', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'tipo.required' => 'El tipo de archivo es obligatorio.',
            'archivo.required' => 'Debes subir un archivo.',
            'archivo.max' => 'El archivo no debe pesar más de 10MB.',
            'archivo.mimes' => 'Solo se permiten archivos JPG, JPEG, PNG, WEBP, PDF, MP4, MOV o AVI.',
        ];
    }
}
