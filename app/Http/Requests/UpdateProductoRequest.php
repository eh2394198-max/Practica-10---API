<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool {
        return Gate::allows('editar-producto');
    }

    public function rules(): array {
        return [
            'nombre'       => 'sometimes|required|string|min:3|max:100',
            'descripcion'  => 'nullable|string|max:500',
            'precio'       => 'sometimes|required|numeric|min:0.01|max:99999',
            'stock'        => 'sometimes|required|integer|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
            'imagen'       => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ];
    }

    public function messages(): array {
        // Mismos mensajes que en el Store
        return [
            'nombre.required'   => 'El nombre del producto es obligatorio.',
            'nombre.min'        => 'El nombre debe tener al menos 3 caracteres.',
            'precio.required'   => 'Debes indicar un precio válido.',
            'precio.min'        => 'El precio debe ser mayor a cero.',
            'stock.integer'     => 'El stock debe ser un número entero.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'imagen.mimes'      => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max'        => 'La imagen no puede superar 2 MB.',
        ];
    }
}