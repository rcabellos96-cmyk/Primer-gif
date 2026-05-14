<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePublicacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'tipo' => ['required', 'in:imagen,pdf,video,otro'],
            'archivo' => [
                'nullable',
                'file',
                'max:10240', // 10MB max
                'mimes:jpg,jpeg,png,webp,pdf,mp4,mov,avi'
            ],
            'estado' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'tipo.required' => 'El tipo de archivo es obligatorio.',
            'archivo.max' => 'El archivo no debe pesar más de 10MB.',
            'archivo.mimes' => 'Solo se permiten archivos JPG, JPEG, PNG, WEBP, PDF, MP4, MOV o AVI.',
        ];
    }
}
