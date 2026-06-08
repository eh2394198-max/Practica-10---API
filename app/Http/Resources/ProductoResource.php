<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
           'id'          => $this->id,
            'categoria_id'=> $this->categoria_id,
            'categoria'   => new CategoriaResource($this->whenLoaded('categoria')),
            'nombre'      => $this->nombre,
// ... resto de tus campos
            'descripcion' => $this->descripcion,
            'precio'      => $this->precio,
            'stock'       => $this->stock,
            'imagen_url'  => $this->imagen ? url('storage/' . $this->imagen) : null,
            'created_at'  => $this->created_at,
        ];
    }
}