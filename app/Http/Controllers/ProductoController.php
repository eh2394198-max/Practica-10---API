<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Http\Resources\ProductoResource; // <-- Aquí está la solución al error 500
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- Necesario para borrar/guardar imágenes
use Illuminate\Support\Facades\Gate;

class ProductoController extends Controller
{
    // PRÁCTICA 07: Paginación y Filtros
    public function index(Request $request)
    {
        try {
            $productos = Producto::with('categoria')
                ->buscar($request->busqueda)
                ->deCategoria($request->categoria_id)
                ->rangoPrecio($request->precio_min, $request->precio_max)
                ->orderBy($request->get('orden', 'nombre'), $request->get('dir', 'asc'))
                ->paginate($request->get('por_pagina', 9));

            return ProductoResource::collection($productos);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // PRÁCTICA 05 y 06: Guardar con imagen y categoría
    public function store(Request $request)
    {
        {
        Gate::authorize('crear-producto'); // <-- Seguridad backend
        // ... deja el resto igual
    }

        $request->validate([
            'categoria_id' => 'nullable|exists:categorias,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpg,png,webp|max:2048'
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($data);
        return new ProductoResource($producto);
    }

    public function show(Producto $producto)
    {
        $producto->load('categoria');
        return new ProductoResource($producto);
    }

    // PRÁCTICA 05 y 06: Actualizar con imagen y categoría
    public function update(Request $request, Producto $producto)
    {
        {
        Gate::authorize('editar-producto'); // <-- Seguridad backend
        // ... deja el resto igual
    }

        $request->validate([
            'categoria_id' => 'nullable|exists:categorias,id',
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpg,png,webp|max:2048'
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);
        return new ProductoResource($producto);
    }

    public function destroy(Producto $producto)
    {
        {
        Gate::authorize('eliminar-producto'); // <-- Seguridad backend
        // ... deja el resto igual
    }
        // Borrar la imagen del servidor si el producto es eliminado
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        
        $producto->delete();
        return response()->json(null, 204);
    }
}