<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProyectoRequest extends FormRequest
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
            'tipo' => ['required', 'string'], // Enum en DB: sitio_web,aplicacion,dashboard,tienda_online,otro
            'imagen' => [
                'nullable',
                'file',
                'max:2048', // 2MB max for project image
                'mimes:jpg,jpeg,png,webp'
            ],
            'enlace' => ['nullable', 'url'],
            'estado' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'imagen.max' => 'La imagen no debe pesar más de 2MB.',
            'imagen.mimes' => 'Solo se permiten imágenes JPG, JPEG, PNG o WEBP.',
            'enlace.url' => 'El enlace debe ser una URL válida.',
        ];
    }
}
