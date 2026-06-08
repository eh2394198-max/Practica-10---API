<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\ProductoResource;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        return CategoriaResource::collection(Categoria::all());
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|string']);
        $categoria = Categoria::create([
            'nombre' => $request->nombre,
            'slug' => Str::slug($request->nombre)
        ]);
        return new CategoriaResource($categoria);
    }

    public function productos(Categoria $categoria)
    {
        return ProductoResource::collection($categoria->productos()->with('categoria')->get());
    }
}