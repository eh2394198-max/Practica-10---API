<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Str;

class CategoriaProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = ['Electrónica', 'Ropa', 'Hogar', 'Deportes'];

        foreach ($categorias as $nombre) {
            // 1. Crea la categoría
            $cat = Categoria::create([
                'nombre' => $nombre,
                'slug'   => Str::slug($nombre),
                'descripcion' => 'Artículos de ' . $nombre
            ]);

            // 2. Crea 5 productos de ejemplo que pertenezcan a esa categoría
            for ($i = 1; $i <= 5; $i++) {
                Producto::create([
                    'categoria_id' => $cat->id,
                    'nombre'       => 'Producto ' . $i . ' de ' . $nombre,
                    'descripcion'  => 'Descripción automática para este producto.',
                    'precio'       => rand(100, 2000) + 0.99,
                    'stock'        => rand(5, 50)
                ]);
            }
        }
    }
}